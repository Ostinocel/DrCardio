//////////////////////////////////////////////////////
// ENUMS
//////////////////////////////////////////////////////

Enum type_mesure {
  photo
  manuel
}

Enum niveau_alerte {
  vert
  orange
  jaune
  rouge
}

Enum type_utilisateur {
  patient
  cardiologue
}

Enum type_identifiant {
  email
  telephone
}

// OTP
Enum type_otp {
  activation
  reset_mot_de_passe
  connexion
  deux_facteurs
}

// Statuts compte (patients, cardiologues)
Enum statut_compte {
  actif
  suspendu
  impaye
}

// Validation cardiologue
Enum statut_validation {
  en_attente
  valide
  rejete
}

// Statut souscription
Enum statut_souscription {
  actif
  suspendu
  resilie
  expire
}

// Statut téléconsultation
Enum statut_teleconsultation {
  planifie
  en_cours
  termine
  annule
}

// Partenariat / contrat
Enum statut_partenariat {
  actif
  en_negociation
  inactif
  suspendu
}

Enum statut_contrat {
  actif
  suspendu
  termine
}

// Transactions / reversements / réconciliations
Enum statut_transaction {
  reussi
  echec
  en_attente
}

Enum statut_reversement {
  en_attente
  paye
  partiel
}

Enum statut_reconciliation {
  a_analyser
  resolu
}

// Biométrie
Enum statut_biometrique {
  actif
  revoque
  expire
}

// Sécurité / alertes
Enum niveau_securite {
  critique
  moyen
  faible
}

Enum statut_alerte {
  nouvelle
  en_cours
  resolue
}

// Tickets support
Enum type_ticket {
  technique
  medical
  paiement
  autre
}

Enum priorite_ticket {
  basse
  normale
  haute
  critique
}

Enum statut_ticket {
  ouvert
  en_cours
  resolu
  ferme
}

// Campagnes
Enum statut_campagne {
  brouillon
  programmee
  envoyee
  annulee
}

//////////////////////////////////////////////////////
// UTILISATEURS & PROFILS
//////////////////////////////////////////////////////

Table utilisateurs {
  id uuid [pk]
  nom_utilisateur varchar [not null, unique]
  mot_de_passe varchar [not null]
  type_utilisateur type_utilisateur [not null, default: 'patient']

  identifiant varchar [not null, unique] // email ou téléphone de login
  type_identifiant type_identifiant [not null, default: 'email']

  is_active boolean [default: false]
  date_activation datetime
  first_connexion boolean [default: false]
  first_password_reset boolean [default: false] // Nouvel attribut pour première réinitialisation
  last_connexion datetime

  tentatives_connexion int [default: 0]
  compte_bloque_jusquau timestamp
  refresh_token_hash varchar
  terms_accepted_at timestamp

  // Polymorphisme => patient ou cardiologue
  profilable_id uuid
  profilable_type varchar

  biometrie_active boolean
  admin boolean [default: false]

  created_at timestamp [default: `now()`]
  updated_at timestamp [default: `now()`]
  deleted_at timestamp
}

// Gestion OTP
Table otps {
  id uuid [pk]

  utilisateur_id uuid [not null]
  code varchar [not null]
  type type_otp [not null, default: 'activation']
  canal type_identifiant [not null, default: 'email']

  expire_at timestamp [not null]
  utilise boolean [default: false]
  utilise_at timestamp

  created_at timestamp [default: `now()`]
}

// Historique des mots de passe
Table historique_mots_de_passe {
  id uuid [pk]

  utilisateur_id uuid [not null]
  mot_de_passe_hash varchar [not null]

  est_actif boolean [default: true]
  date_changement timestamp [default: `now()`]
  date_expiration timestamp
  cree_par varchar // "system" ou id admin si changement forcé

  created_at timestamp [default: `now()`]
}

Table utilisateurs_biometriques {
  id bigint [pk, increment]

  utilisateur_id uuid [not null]
  biometric_type varchar(50)
  template bytea [not null]

  status statut_biometrique [default: 'actif']
  device_info varchar
  last_used_at timestamp

  created_at timestamp [default: `now()`]
}

Table info_utilisateurs {
  id uuid [pk]
  nom varchar [not null]
  prenom varchar [not null]
  email varchar [unique]
  telephone varchar [not null, unique]
  date_naissance date
  sexe varchar
  photo varchar
  adresse varchar

  pays varchar
  ville varchar
  fuseau_horaire varchar
  profession varchar

  email_verifie boolean [default: false]
  telephone_verifie boolean [default: false]
  date_maj_profil timestamp

  type_utilisateur type_utilisateur [not null]
  utilisateur_id uuid

  created_at timestamp [default: `now()`]
  updated_at timestamp [default: `now()`]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// PATIENTS, CARDIOLOGUES, DOSSIERS
//////////////////////////////////////////////////////

Table patients {
  id uuid [pk]
  info_utilisateur_id uuid [not null]
  statut_compte statut_compte

  abonnement_id uuid
  cardiologue_id uuid

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table cardiologues {
  id uuid [pk]
  info_utilisateur_id uuid [not null]

  specialite varchar
  hopital varchar
  annees_experience int
  qr_code_unique varchar
  numero_ordre varchar

  statut_validation statut_validation
  statut_compte statut_compte

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table dossier_patients {
  id uuid [pk]
  patient_id uuid [not null]

  poids_actuel decimal
  taille decimal
  imc decimal

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// ABONNEMENTS & SOUSCRIPTIONS
//////////////////////////////////////////////////////

Table abonnements {
  id uuid [pk]
  type varchar [not null] // Standard, Premium, Famille, Hospital
  prix_mensuel decimal [not null]
  fonctionnalites longtext

  commission_plateforme decimal
  commission_cardiologue decimal

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table souscriptions {
  id uuid [pk]

  patient_id uuid [not null]
  abonnement_id uuid [not null]
  cardiologue_id uuid
  hopital_id uuid

  statut statut_souscription [not null]
  auto_renouvellement boolean
  date_debut date [not null]
  date_fin date

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// MESURES DE TENSION & CONTEXTES
//////////////////////////////////////////////////////

Table mesures_de_tension {
  id uuid [pk]

  patient_id uuid [not null]
  date_heure timestamp [not null]
  systolique decimal [not null]
  diastolique decimal [not null]
  pouls decimal

  niveau_alerte niveau_alerte [not null]
  type type_mesure [not null]

  contexte_id uuid

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table contextes {
  id uuid [pk]
  patient_id uuid [not null]
  mesure_id uuid

  medicaments longtext
  poids_actuel decimal
  activite_physique varchar
  notes longtext

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table types_de_contexte {
  id uuid [pk]
  type varchar [not null]
  description longtext

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table elements_de_contexte {
  id uuid [pk]
  type_contexte_id uuid
  contexte_id uuid

  commentaire longtext
  date_heure timestamp [not null]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// DOCUMENTS MEDICAUX & MALAISES
//////////////////////////////////////////////////////

Table documents_medicaux {
  id uuid [pk]
  patient_id uuid [not null]

  type_document varchar [not null]
  date timestamp [not null]
  chemin_fichier varchar [not null]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table journal_malaises {
  id uuid [pk]
  patient_id uuid [not null]

  date_heure timestamp [not null]
  description text [not null]
  fichier_audio varchar

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// FEEDBACK & REVIEWS
//////////////////////////////////////////////////////

Table reviews {
  id uuid [pk]

  cardiologue_id uuid [not null]
  patient_id uuid [not null]

  type_entite varchar [not null]
  reviewable_id uuid [not null]
  reviewable_type varchar [not null]

  commentaire longtext
  note int [not null]
  date_heure timestamp [not null]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table feedback_mesures {
  id uuid [pk]

  cardiologue_id uuid [not null]
  mesure_id uuid [not null]

  commentaire longtext
  note int
  date_heure timestamp [not null]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// MESSAGERIE & NOTIFICATIONS
//////////////////////////////////////////////////////

Table messages {
  id uuid [pk]

  emetteur_id uuid [not null]
  recepteur_id uuid [not null]

  date_heure timestamp [not null]
  contenu text [not null]
  type_piece_jointe varchar
  statut_lu boolean [default: false]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table notifications {
  id uuid [pk]

  user_id uuid [not null]
  type_notification varchar [not null]
  message text [not null]
  date_heure timestamp [not null]
  lu boolean [default: false]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// TELECONSULTATIONS
//////////////////////////////////////////////////////

Table teleconsultations {
  id uuid [pk]

  patient_id uuid [not null]
  cardiologue_id uuid [not null]

  date_heure timestamp [not null]
  statut statut_teleconsultation [not null]
  lien_video varchar

  duree_secondes int
  qualite_score decimal
  perte_paquets_pourcent decimal
  echec_connexion boolean
  raison_echec varchar

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// HOPITAUX & PARTENARIATS
//////////////////////////////////////////////////////

Table hopitaux {
  id uuid [pk]
  nom varchar [not null]
  ville varchar
  pays varchar
  statut_partenariat statut_partenariat

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table partenariats_cardiologue_hopital {
  id uuid [pk]

  cardiologue_id uuid [not null]
  hopital_id uuid [not null]

  type_contrat varchar
  statut statut_contrat
  date_debut date
  date_fin date

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// FINANCES
//////////////////////////////////////////////////////

Table transactions_paiement {
  id uuid [pk]

  patient_id uuid [not null]
  abonnement_id uuid [not null]
  souscription_id uuid
  cardiologue_id uuid
  hopital_id uuid

  montant decimal [not null]
  devise varchar
  moyen_paiement varchar
  statut statut_transaction [not null]
  reference_paiement varchar
  raison_echec longtext

  date_heure timestamp [not null]
  est_reconcilie boolean [default: false]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table reversements_cardiologues {
  id uuid [pk]

  cardiologue_id uuid [not null]
  periode varchar [not null]
  montant_du decimal [not null]
  montant_paye decimal [not null]
  statut statut_reversement [not null]

  date_paiement timestamp
  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table reconciliations_financieres {
  id uuid [pk]

  periode varchar [not null]
  source varchar [not null]
  ecart_montant decimal [not null]
  nb_transactions_incoherentes int [not null]
  statut statut_reconciliation [not null]

  details longtext
  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// ADMIN, ROLES, LOGS (BACKOFFICE)
//////////////////////////////////////////////////////

Table admins {
  id uuid [pk]

  nom varchar [not null]
  prenom varchar [not null]
  email varchar [not null, unique]
  mot_de_passe varchar [not null]
  super_admin boolean [default: false]

  dernier_login_at timestamp
  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table logs_systeme {
  id uuid [pk]

  type_log varchar [not null]
  niveau varchar [not null] // on pourrait aussi en faire un Enum
  action varchar [not null]
  resultat varchar [not null]

  utilisateur_type varchar
  utilisateur_id uuid
  justification longtext

  ip varchar
  details longtext

  created_at timestamp [not null]
}

Table alertes_securite {
  id uuid [pk]

  type_alerte varchar [not null]
  niveau niveau_securite [not null]
  description longtext
  statut statut_alerte [not null]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  resolved_at timestamp
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// SUPPORT
//////////////////////////////////////////////////////

Table tickets_support {
  id uuid [pk]

  createur_type varchar [not null]
  createur_id uuid [not null]

  admin_assigne_id uuid

  type_ticket type_ticket [not null]
  sujet varchar [not null]
  description longtext
  priorite priorite_ticket [not null]
  statut statut_ticket [not null]

  date_ouverture timestamp [not null]
  date_cloture timestamp

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// CAMPAGNES
//////////////////////////////////////////////////////

Table campagnes_communication {
  id uuid [pk]

  titre varchar [not null]
  canal varchar [not null]
  contenu longtext [not null]

  audience_cible varchar

  date_programmee timestamp
  date_envoi timestamp
  statut statut_campagne [not null]

  taux_ouverture decimal
  taux_clic decimal

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

Table cibles_campagne {
  id uuid [pk]

  campagne_id uuid [not null]
  utilisateur_id uuid [not null]

  resultat_envoi varchar
  ouvert boolean
  clique boolean

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// PARAMETRES API PAIEMENT
//////////////////////////////////////////////////////

Table api_cles_paiement {
  id uuid [pk]

  fournisseur varchar [not null]
  identifiant_compte varchar [not null]
  cle_publique varchar
  cle_privee varchar
  actif boolean [default: true]

  created_at timestamp [not null]
  updated_at timestamp [not null]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// ROLES & PERMISSIONS (APP)
//////////////////////////////////////////////////////

Table roles {
  id uuid [pk]

  nom varchar [not null, unique]
  description longtext
  scope varchar // 'global', 'patient', 'cardiologue', 'admin', etc.

  created_at timestamp [not null, default: `now()`]
  updated_at timestamp [not null, default: `now()`]
  deleted_at timestamp
}

Table permissions {
  id uuid [pk]

  code varchar [not null, unique] // ex: 'mesures.create', 'patients.view'
  description longtext
  categorie varchar

  created_at timestamp [not null, default: `now()`]
  updated_at timestamp [not null, default: `now()`]
  deleted_at timestamp
}

Table roles_permissions {
  id uuid [pk]

  role_id uuid [not null]
  permission_id uuid [not null]

  created_at timestamp [not null, default: `now()`]
  updated_at timestamp [not null, default: `now()`]
  deleted_at timestamp
}

Table utilisateurs_roles {
  id uuid [pk]

  utilisateur_id uuid [not null]
  role_id uuid [not null]

  created_at timestamp [not null, default: `now()`]
  updated_at timestamp [not null, default: `now()`]
  deleted_at timestamp
}

Table utilisateurs_permissions {
  id uuid [pk]

  utilisateur_id uuid [not null]
  permission_id uuid [not null]

  created_at timestamp [not null, default: `now()`]
  updated_at timestamp [not null, default: `now()`]
  deleted_at timestamp
}

//////////////////////////////////////////////////////
// RELATIONS
//////////////////////////////////////////////////////

Ref: otps.utilisateur_id > utilisateurs.id
Ref: historique_mots_de_passe.utilisateur_id > utilisateurs.id
Ref: utilisateurs_biometriques.utilisateur_id > utilisateurs.id

Ref: info_utilisateurs.utilisateur_id > utilisateurs.id

Ref: patients.info_utilisateur_id > info_utilisateurs.id
Ref: patients.abonnement_id > abonnements.id
Ref: patients.cardiologue_id > cardiologues.id

Ref: cardiologues.info_utilisateur_id > info_utilisateurs.id

Ref: dossier_patients.patient_id > patients.id

Ref: souscriptions.patient_id > patients.id
Ref: souscriptions.abonnement_id > abonnements.id
Ref: souscriptions.cardiologue_id > cardiologues.id
Ref: souscriptions.hopital_id > hopitaux.id

Ref: mesures_de_tension.patient_id > patients.id
Ref: mesures_de_tension.contexte_id > contextes.id

Ref: contextes.patient_id > patients.id
Ref: contextes.mesure_id > mesures_de_tension.id

Ref: elements_de_contexte.type_contexte_id > types_de_contexte.id
Ref: elements_de_contexte.contexte_id > contextes.id

Ref: documents_medicaux.patient_id > patients.id

Ref: journal_malaises.patient_id > patients.id

Ref: reviews.cardiologue_id > cardiologues.id
Ref: reviews.patient_id > patients.id

Ref: feedback_mesures.cardiologue_id > cardiologues.id
Ref: feedback_mesures.mesure_id > mesures_de_tension.id

Ref: messages.emetteur_id > utilisateurs.id
Ref: messages.recepteur_id > utilisateurs.id

Ref: notifications.user_id > utilisateurs.id

Ref: teleconsultations.patient_id > patients.id
Ref: teleconsultations.cardiologue_id > cardiologues.id

Ref: partenariats_cardiologue_hopital.cardiologue_id > cardiologues.id
Ref: partenariats_cardiologue_hopital.hopital_id > hopitaux.id

Ref: transactions_paiement.patient_id > patients.id
Ref: transactions_paiement.abonnement_id > abonnements.id
Ref: transactions_paiement.souscription_id > souscriptions.id
Ref: transactions_paiement.cardiologue_id > cardiologues.id
Ref: transactions_paiement.hopital_id > hopitaux.id

Ref: reversements_cardiologues.cardiologue_id > cardiologues.id

Ref: logs_systeme.utilisateur_id > utilisateurs.id

Ref: tickets_support.createur_id > utilisateurs.id
Ref: tickets_support.admin_assigne_id > admins.id



Ref: cibles_campagne.campagne_id > campagnes_communication.id
Ref: cibles_campagne.utilisateur_id > utilisateurs.id

Ref: roles_permissions.role_id > roles.id
Ref: roles_permissions.permission_id > permissions.id

Ref: utilisateurs_roles.utilisateur_id > utilisateurs.id
Ref: utilisateurs_roles.role_id > roles.id

Ref: utilisateurs_permissions.utilisateur_id > utilisateurs.id
Ref: utilisateurs_permissions.permission_id > permissions.id
