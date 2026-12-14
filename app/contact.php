<?php
declare(strict_types=1);

const CONTACT_PER_IP_HOUR = 5;
const CONTACT_PER_DAY = 100;

function contact_topics(): array
{
    $t = ['' => 'Question générale'];
    foreach (poles() as $slug => $p) $t[$slug] = 'Seveo ' . html_entity_decode($p['short'][0]);
    return $t;
}

function contact_blank(): array
{
    return ['name' => '', 'email' => '', 'phone' => '', 'topic' => '', 'message' => '', 'consent' => ''];
}

function contact_handle(): array
{
    $form = contact_blank();
    foreach ($form as $k => $_) $form[$k] = trim((string)($_POST[$k] ?? ''));
    $errors = [];

    if (trim((string)($_POST['website'] ?? '')) !== '') return ['ok' => true, 'errors' => [], 'form' => $form];

    $age = resa_token_age((string)($_POST['t'] ?? ''));
    if ($age === null || $age > 7200) return ['ok' => false, 'errors' => ['_' => 'Le formulaire a expiré, veuillez l’envoyer de nouveau.'], 'form' => $form];
    if ($age < RESA_MIN_SECONDS) return ['ok' => false, 'errors' => ['_' => 'Envoi trop rapide, réessayez dans un instant.'], 'form' => $form];

    $topics = contact_topics();
    if (!array_key_exists($form['topic'], $topics)) $form['topic'] = '';
    if (preg_match('/[\x00-\x1f]/', $form['name']) || mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120) $errors['name'] = 'Indiquez votre nom (2 à 120 caractères).';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) $errors['email'] = 'Adresse e-mail invalide.';
    if ($form['phone'] !== '' && !preg_match('/^[0-9 +().-]{6,40}$/', $form['phone'])) $errors['phone'] = 'Numéro de téléphone invalide.';
    if (!captcha_check()) $errors['captcha'] = 'Mauvaise réponse à la question captcha, réessayez.';
    if ($form['consent'] !== '1') $errors['consent'] = 'Merci de cocher la case pour accepter la politique de confidentialité.';
    if (mb_strlen($form['message']) < 10) $errors['message'] = 'Écrivez votre message (10 caractères minimum).';
    elseif (mb_strlen($form['message']) > 3000) $errors['message'] = 'Message trop long (3 000 caractères maximum).';
    if ($errors) return ['ok' => false, 'errors' => $errors, 'form' => $form];

    $pdo = db();
    $st = $pdo->prepare('SELECT COUNT(*) FROM contacts WHERE ip_hash = ? AND created_at > ?');
    $st->execute([resa_ip_hash(), date('Y-m-d H:i:s', time() - 3600)]);
    if ((int)$st->fetchColumn() >= CONTACT_PER_IP_HOUR) return ['ok' => false, 'errors' => ['_' => 'Trop de messages envoyés depuis votre connexion. Réessayez plus tard.'], 'form' => $form];
    $st = $pdo->prepare('SELECT COUNT(*) FROM contacts WHERE created_at > ?');
    $st->execute([date('Y-m-d H:i:s', time() - 86400)]);
    if ((int)$st->fetchColumn() >= CONTACT_PER_DAY) return ['ok' => false, 'errors' => ['_' => 'Le formulaire est momentanément indisponible. Réessayez demain.'], 'form' => $form];

    $pdo->prepare('INSERT INTO contacts (name, email, phone, topic, message, status, email_sent, created_at, ip_hash) VALUES (?,?,?,?,?,?,0,?,?)')
        ->execute([$form['name'], $form['email'], $form['phone'], $form['topic'], $form['message'], 'new', now(), resa_ip_hash()]);
    $id = (int)$pdo->lastInsertId();

    $base = rtrim((string)config('site_url', ''), '/');
    $label = $topics[$form['topic']];
    $body = "Nouveau message depuis le site (n° $id)\n\nSujet : $label\nNom : {$form['name']}\nE-mail : {$form['email']}\nTéléphone : " . ($form['phone'] !== '' ? $form['phone'] : 'non précisé') . "\n\n"
          . "Message :\n{$form['message']}\n\n"
          . "Vous pouvez répondre directement à cet e-mail : la réponse ira à l'expéditeur.\n"
          . ($base !== '' ? "Voir dans l'administration : $base/admin/messages.php\n" : '');
    $to = (string)config('contact_to', config('contact_email', ''));
    $sent = send_mail($to, 'Message du site : ' . $label . ' — ' . $form['name'], $body, $form['email']);
    if ($sent) $pdo->prepare('UPDATE contacts SET email_sent = 1 WHERE id = ?')->execute([$id]);
    else error_log("Message de contact $id enregistré mais e-mail non envoyé (vérifiez la section « mail » de app/config.php)");
    return ['ok' => true, 'errors' => [], 'form' => contact_blank()];
}
