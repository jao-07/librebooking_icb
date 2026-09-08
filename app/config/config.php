<?php
error_reporting(E_ALL & ~E_NOTICE);
array (
'settings' =>
array (
'app.title' => 'LibreBooking',
'app.debug' => false,
'admin.email' => 'admin@example.com',
'admin.email.name' => 'LB Administrator',
'company.name' => '',
'company.url' => '',
'default.timezone' => 'Europe/London',
'default.language' => 'pt_br',
'enabled.languages' => '',
'script.url' => 'http://localhost/Web/',
'install.password' => '235e93c3f112992a765809417d08185bd6c39115048fe9a7c9',
'cache.templates' => false,
'use.local.js.libs' => true,
'inactivity.timeout' => 30,
'home.url' => '',
'logout.url' => '',
'default.homepage' => 2,
'default.page.size' => 50,
'css.extension.file' => '',
'css.theme' => 'default',
'name.format' => '{first} {last}',
'google.analytics.tracking.id' => '',
'slack.token' => '',
'pages' =>
array (
'configuration.enabled' => true,
),
'database' =>
array (
'type' => 'mysql',
'hostspec' => 'db',
'name' => 'librebooking',
'user' => 'lb_user',
'password' => 'lb_password',
),
'phpmailer' =>
array (
'mailer' => 'smtp',
'smtp.host' => '',
'smtp.port' => 25,
'smtp.secure' => '',
'smtp.autotls' => true,
'smtp.auth' => true,
'smtp.username' => '',
'smtp.password' => '',
'sendmail.path' => '/usr/sbin/sendmail',
'smtp.debug' => false,
),
'email' =>
array (
'enabled' => false,
'enforce.custom.template' => false,
'default.from.address' => 'no-reply@example.com',
'default.from.name' => 'LB',
),
'logging' =>
array (
'folder' => '/var/log/librebooking/log',
'level' => 'error',
'sql' => false,
),
'uploads' =>
array (
'image.upload.directory' => 'Web/uploads/images',
'image.upload.url' => 'uploads/images',
'reservation.attachments.enabled' => false,
'reservation.attachment.path' => 'uploads/reservation',
'reservation.attachment.extensions' => 'csv,doc,docx,gif,jpeg,jpg,pdf,png,ppt,pptx,txt,xls,xlsx',
),
'reservation.notify' =>
array (
'application.admin.add' => false,
'application.admin.update' => false,
'application.admin.delete' => false,
'application.admin.approval' => false,
'group.admin.add' => false,
'group.admin.update' => false,
'group.admin.delete' => false,
'group.admin.approval' => false,
'resource.admin.add' => false,
'resource.admin.update' => false,
'resource.admin.delete' => false,
'resource.admin.approval' => false,
),
'schedule' =>
array (
'auto.scroll.today' => false,
'show.week.numbers' => false,
'hide.blocked.periods' => false,
'show.inaccessible.resources' => false,
'reservation.label' => '{title}',
'use.per.user.colors' => false,
'update.highlight.minutes' => 0,
'fast.reservation.load' => false,
'load.mobile.views' => true,
),
'reservation' =>
array (
'prevent.participation' => true,
'prevent.recurrence' => false,
'allow.guest.participation' => false,
'allow.wait.list' => false,
'start.time.constraint' => 'future',
'updates.require.approval' => false,
'title.required' => true,
'description.required' => false,
'checkin.minutes.prior' => 5,
'checkin.admin.only' => false,
'checkout.admin.only' => true,
'reminders.enabled' => false,
'default.start.reminder' => '',
'default.end.reminder' => '',
),
'reservation.labels' =>
array (
'ics.summary' => '{title}',
'ics.my.summary' => '{title}',
'rss.description' => '
Start {startdate}
End {enddate}
Organizer {name}
Description {description}
',
'my.calendar' => '{resourcename} {title}',
'resource.calendar' => '{name}',
'reservation.popup' => '',
),
'reports' =>
array (
'allow.all.users' => false,
),
'registration' =>
array (
'allow.self.registration' => false,
'require.phone' => false,
'require.position' => false,
'require.organization' => false,
'hide.phone' => false,
'hide.position' => false,
'hide.organization' => false,
'captcha.enabled' => true,
'require.email.activation' => false,
'auto.subscribe.email' => false,
'notify.admin' => false,
),
'resource' =>
array (
'contact.is.user' => false,
),
'tablet.view' =>
array (
'allow.reservations' => true,
'allow.guest.reservations' => false,
'auto.suggest.emails' => false,
),
'ics' =>
array (
'enabled' => true,
'subscription.key' => '',
'future.days' => 30,
'past.days' => 0,
),
'cleanup' =>
array (
'years.old.data' => 3,
'delete.old.announcements' => false,
'delete.old.blackouts' => false,
'delete.old.reservations' => false,
),
'password' =>
array (
'disable.reset' => true,
'minimum.letters' => 6,
'minimum.numbers' => 0,
'upper.and.lower' => false,
),
'privacy' =>
array (
'view.schedules' => false,
'view.reservations' => false,
'hide.user.details' => true,
'hide.reservation.details' => false,
'allow.guest.reservations' => false,
'public.future.days' => 360,
),
'recaptcha' =>
array (
'enabled' => false,
'public.key' => '',
'private.key' => '',
'request.method' => 'curl',
),
'security' =>
array (
'headers' => false,
'strict-transport' => 'max-age=31536000',
'x-frame' => 'deny',
'x-content-type' => 'nosniff',
'content-security-policy' => '',
),
'credits' =>
array (
'enabled' => false,
'allow.purchase' => false,
),
'authentication' =>
array (
'hide.login.prompt' => false,
'captcha.on.login' => false,
'required.email.domains' => '',
'google.login.enabled' => false,
'google.client.id' => '',
'google.client.secret' => '',
'google.redirect.uri' => '/Web/google-auth.php',
'microsoft.login.enabled' => false,
'microsoft.client.id' => '',
'microsoft.tenant.id' => 'common',
'microsoft.client.secret' => '',
'microsoft.redirect.uri' => '/Web/microsoft-auth.php',
'facebook.login.enabled' => false,
'facebook.client.id' => '',
'facebook.client.secret' => '',
'facebook.redirect.uri' => '/Web/facebook-auth.php',
'keycloak.login.enabled' => false,
'keycloak.url' => '',
'keycloak.realm' => '',
'keycloak.client.id' => '',
'keycloak.client.secret' => '',
'keycloak.client.uri' => '/Web/keycloak-auth.php',
'oauth2.login.enabled' => false,
'oauth2.name' => 'OAuth2',
'oauth2.strip.trailing.slash' => true,
'oauth2.url.authorize' => '',
'oauth2.url.token' => '',
'oauth2.url.userinfo' => '',
'oauth2.client.id' => '',
'oauth2.client.secret' => '',
'oauth2.client.uri' => '/Web/oauth2-auth.php',
),
'plugins' =>
array (
'authentication' => '',
'authorization' => '',
'export' => '',
'permission' => '',
'postregistration' => '',
'prereservation' => '',
'postreservation' => '',
'styling' => '',
),
'api' =>
array (
'enabled' => false,
'registration.allow.self' => false,
'authentication.group' => '',
'accessories.ro.group' => '',
'accounts.ro.group' => '',
'accounts.rw.group' => '',
'attributes.ro.group' => '',
'groups.ro.group' => '',
'reservations.ro.group' => '',
'reservations.rw.group' => '',
'resources.ro.group' => '',
'schedules.ro.group' => '',
'users.ro.group' => '',
),
),
) ?>
