<?php
declare(strict_types=1);

const RESA_MIN_SECONDS = 4;
const RESA_PER_IP_HOUR = 5;
const RESA_PER_DAY = 200;

function resa_token(): string
{
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t, (string)config('install_key', ''));
}

function resa_token_age(string $tok): ?int
{
    if (!preg_match('/^(\d{9,12})\.([a-f0-9]{64})$/', $tok, $m)) return null;
    if (!hash_equals(hash_hmac('sha256', $m[1], (string)config('install_key', '')), $m[2])) return null;
    return time() - (int)$m[1];
}

function resa_ip_hash(): string
{
    return hash_hmac('sha256', client_ip(), (string)config('install_key', ''));
}

function resa_blank(): array
{
    return ['name' => '', 'email' => '', 'phone' => '', 'desired_date' => '', 'quantity' => '1', 'message' => '', 'consent' => ''];
}

function resa_handle(array $item): array
{
    $form = resa_blank();
    foreach ($form as $k => $_) $form[$k] = trim((string)($_POST[$k] ?? ''));
    $errors = [];

    if (trim((string)($_POST['website'] ?? '')) !== '') return ['ok' => true, 'errors' => [], 'form' => $form];

    $age = resa_token_age((string)($_POST['t'] ?? ''));
    if ($age === null || $age > 7200) return ['ok' => false, 'errors' => ['_' => 'Le formulaire a expiré, veuillez l’envoyer de nouveau.'], 'form' => $form];
    if ($age < RESA_MIN_SECONDS) return ['ok' => false, 'errors' => ['_' => 'Envoi trop rapide, réessayez dans un instant.'], 'form' => $form];

    if (preg_match('/[\x00-\x1f]/', $form['name']) || mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120) $errors['name'] = 'Indiquez votre nom (2 à 120 caractères).';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) $errors['email'] = 'Adresse e-mail invalide.';
    if ($form['phone'] !== '' && !preg_match('/^[0-9 +().-]{6,40}$/', $form['phone'])) $errors['phone'] = 'Numéro de téléphone invalide.';
    if ($form['desired_date'] !== '') {
        $d = DateTime::createFromFormat('!Y-m-d', $form['desired_date']);
        if (!$d || $d->format('Y-m-d') !== $form['desired_date'] || $d < new DateTime('today') || $d > new DateTime('+3 years')) $errors['desired_date'] = 'Date invalide (elle ne peut pas être passée).';
    }
    if (!ctype_digit($form['quantity']) || (int)$form['quantity'] < 1 || (int)$form['quantity'] > 999) $errors['quantity'] = 'Quantité invalide (1 à 999).';
    if (!captcha_check()) $errors['captcha'] = 'Mauvaise réponse à la question captcha, réessayez.';
    if ($form['consent'] !== '1') $errors['consent'] = 'Merci de cocher la case pour accepter la politique de confidentialité.';
    if (mb_strlen($form['message']) > 2000) $errors['message'] = 'Message trop long (2 000 caractères maximum).';
    if ($errors) return ['ok' => false, 'errors' => $errors, 'form' => $form];

    $pdo = db();
    $since = date('Y-m-d H:i:s', time() - 3600);
    $st = $pdo->prepare('SELECT COUNT(*) FROM reservations WHERE ip_hash = ? AND created_at > ?');
    $st->execute([resa_ip_hash(), $since]);
    if ((int)$st->fetchColumn() >= RESA_PER_IP_HOUR) return ['ok' => false, 'errors' => ['_' => 'Trop de demandes envoyées depuis votre connexion. Réessayez plus tard ou écrivez-nous directement.'], 'form' => $form];
    $st = $pdo->prepare('SELECT COUNT(*) FROM reservations WHERE created_at > ?');
    $st->execute([date('Y-m-d H:i:s', time() - 86400)]);
    if ((int)$st->fetchColumn() >= RESA_PER_DAY) return ['ok' => false, 'errors' => ['_' => 'Les réservations en ligne sont momentanément indisponibles. Écrivez-nous directement.'], 'form' => $form];

    $pdo->prepare('INSERT INTO reservations (item_id, item_title, name, email, phone, desired_date, quantity, message, status, email_sent, created_at, ip_hash)
                   VALUES (?,?,?,?,?,?,?,?,?,0,?,?)')
        ->execute([$item['id'], $item['title'], $form['name'], $form['email'], $form['phone'], $form['desired_date'] ?: null, (int)$form['quantity'], $form['message'], 'new', now(), resa_ip_hash()]);
    $id = (int)$pdo->lastInsertId();

    $to = (string)config('reservation_to', config('contact_email', ''));
    $base = rtrim((string)config('site_url', ''), '/');
    $body = "Nouvelle demande de réservation (n° $id)\n\n"
          . "Produit : {$item['title']}" . ($item['maker'] !== '' ? " ({$item['maker']})" : '') . ($item['price'] !== null ? ' — ' . price_fmt($item['price']) : '') . "\n"
          . "Quantité / personnes : {$form['quantity']}\n"
          . 'Date souhaitée : ' . ($form['desired_date'] !== '' ? date('d/m/Y', strtotime($form['desired_date'])) : 'non précisée') . "\n\n"
          . "Nom : {$form['name']}\nE-mail : {$form['email']}\nTéléphone : " . ($form['phone'] !== '' ? $form['phone'] : 'non précisé') . "\n\n"
          . "Message :\n" . ($form['message'] !== '' ? $form['message'] : '(aucun)') . "\n\n"
          . "Vous pouvez répondre directement à cet e-mail : la réponse ira au client.\n"
          . ($base !== '' ? "Voir dans l'administration : $base/admin/demandes.php\n" : '');
    $sent = send_mail($to, 'Réservation : ' . $item['title'] . ' — ' . $form['name'], $body, $form['email']);
    if ($sent) $pdo->prepare('UPDATE reservations SET email_sent = 1 WHERE id = ?')->execute([$id]);
    else error_log("Réservation $id enregistrée mais e-mail non envoyé (vérifiez la section « mail » de app/config.php)");
    return ['ok' => true, 'errors' => [], 'form' => resa_blank()];
}
