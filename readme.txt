=== Create2be – Divi Form Enhancements ===
Version: 1.1.0
License: GPL-2.0-or-later

Installation : retirer les anciens CSS et JS de personnalisation des formulaires (uniquement les blocs Create2be), installer le ZIP via Extensions > Ajouter > Téléverser, activer et purger les caches. Compatible avec un déploiement ZIP MainWP. Aucun réglage supplémentaire.

Fonctions : alignement des choix multilignes, erreurs individuelles FR/NL/EN, résumé des champs obligatoires sans liste, nettoyage des listes vides, attributs ARIA sur les champs classiques. Les cases à cocher et boutons radio conservent la validation native. Ne configure ni SMTP ni Turnstile. Ne modifie pas les données envoyées.

Les ressources sont chargées sur les pages front-end détectées comme Divi, y compris les pages sans formulaire, pour couvrir les modèles Theme Builder. JS n'installe des observateurs que sur les formulaires/messages présents à l'initialisation. Les formulaires injectés après initialisation ne sont pas pris en charge dans cette version. Pas de table, option ou dépendance supplémentaire. Seule requête externe : la lecture de la dernière version publiée sur GitHub, lorsque WordPress vérifie les mises à jour.

Tests avant généralisation : formulaire vide, e-mail invalide, correction des champs, consentement seul manquant, envoi réel FR/NL, erreurs Turnstile, confirmation, logs SMTP, plusieurs formulaires sur une page, affichage mobile. Dans Divi, sélectionner à la fois le fournisseur Turnstile et le compte correspondant. Vérifier Siteverify côté serveur. Les sélecteurs reposent sur le HTML observé précédemment, et le comportement de la disparition des erreurs dépend des classes natives Divi. Ne pas supprimer les protections antispam en production.

Désactivation : retire les ressources sans laisser de données en base. Réactiver les anciens snippets uniquement si nécessaire.

1.0.0 : version initiale.
1.0.1 : reconnaissance du message localisé natif de Divi (et_pb_custom.fill_message), notamment « Veuillez renseigner les champs suivants : ».
1.0.2 : harmonisation de la couleur des bordures des cases à cocher et boutons radio invalides, ainsi que du libellé des cases à cocher (#a61b1b). Validation native inchangée.
1.1.0 : les nouvelles versions sont proposées dans WordPress et MainWP.
