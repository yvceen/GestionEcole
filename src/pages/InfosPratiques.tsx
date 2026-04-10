import React from "react";
import Layout from "../components/layout/Layout";
import {
  Clock,
  Book,
  School,
  Info,
  FileText,
  CreditCard,
  HelpCircle,
} from "lucide-react";
import { motion } from "framer-motion";

const InfosPratiques = () => {
  return (
    <Layout>
      <div className="pt-24 md:pt-28 bg-slate-50 pb-16">
        {/* HERO – Infos pratiques */}
        <section className="bg-gradient-to-r from-slate-100 via-pink-50 to-sky-100 border-b border-white/60">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8 py-12 md:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[3fr,2fr] gap-10 items-center">
              {/* Texte */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
              >
                <p className="text-xs uppercase tracking-[0.3em] text-slate-500 mb-3">
                  INFORMATIONS PRATIQUES
                </p>
                <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">
                  Bien s&apos;organiser au quotidien
                </h1>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-3">
                  Retrouvez ici les informations essentielles sur le
                  fonctionnement du Groupe Scolaire{" "}
                  <span className="text-pink-500 font-semibold">Achbal</span>{" "}
                  <span className="text-sky-500 font-semibold">Ryad</span> :
                  horaires, fournitures, uniformes, transport scolaire,
                  inscriptions et plus encore.
                </p>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed">
                  Certaines informations sont en cours d&apos;actualisation et
                  seront publiées progressivement. Les sections marquées{" "}
                  <span className="font-semibold">“Bientôt”</span> seront
                  complétées dans les prochaines mises à jour.
                </p>
              </motion.div>

              {/* Carte récap rapide */}
              <motion.div
                initial={{ opacity: 0, x: 25 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="relative"
              >
                <div className="absolute -top-6 -right-6 h-20 w-20 rounded-full bg-pink-200/60 blur-2xl" />
                <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-sky-200/60 blur-3xl" />

                <div className="relative rounded-3xl bg-white/85 backdrop-blur-xl shadow-xl border border-white/70 p-6 md:p-7">
                  <h2 className="text-sm font-semibold text-slate-900 mb-4">
                    Aperçu rapide
                  </h2>
                  <div className="space-y-3 text-xs md:text-sm text-slate-700">
                    <div className="flex items-center justify-between gap-3">
                      <span className="flex items-center gap-2">
                        <Clock className="h-4 w-4 text-sky-500" />
                        Heures de cours
                      </span>
                      <span className="text-[11px] leading-tight text-right text-slate-600">
                        Lun–Jeu : 8h30–12h00 / 14h00–17h00
                        <br />
                        Ven : 8h30–12h30
                      </span>
                    </div>

                    {/* Uniformes – mis en avant */}
                    <div className="flex items-center justify-between gap-3">
                      <span className="flex items-center gap-2">
                        <School className="h-4 w-4 text-emerald-500" />
                        Uniformes
                      </span>
                      <span className="text-[11px] leading-tight text-right text-emerald-700">
                        Uniforme obligatoire
                        <br />
                        pour tous les élèves
                      </span>
                    </div>

                    {/* Transport scolaire avec WhatsApp */}
                    <div className="flex items-center justify-between gap-3">
                      <span className="flex items-center gap-2">
                        <Info className="h-4 w-4 text-amber-500" />
                        Transport scolaire
                      </span>
                      <span className="text-[11px] leading-tight text-right text-slate-700">
                        Infos & circuits :
                        <br />
                        WhatsApp 07 07 64 94 91
                      </span>
                    </div>
                  </div>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* BLOC HORAIRES & onglets visuels */}
        <section className="py-14 md:py-16">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5 }}
              className="bg-white rounded-3xl shadow-md border border-slate-100 overflow-hidden"
            >
              {/* Tabs visuels (non interactifs pour l’instant) */}
              <div className="flex flex-wrap border-b border-slate-100 bg-slate-50/60">
                <button className="px-6 py-3 text-xs md:text-sm font-medium text-slate-900 border-b-2 border-sky-400">
                  Horaires
                </button>
                <button className="px-6 py-3 text-xs md:text-sm text-slate-500 hover:text-sky-600 transition">
                  Fournitures
                </button>
                <button className="px-6 py-3 text-xs md:text-sm text-slate-500 hover:text-sky-600 transition">
                  Règlement & vie scolaire
                </button>
              </div>

              {/* Contenu Horaires */}
              <div className="p-6 md:p-8">
                <div className="flex items-center mb-6 gap-3">
                  <div className="h-10 w-10 rounded-2xl bg-sky-50 flex items-center justify-center">
                    <Clock className="h-6 w-6 text-sky-500" />
                  </div>
                  <div>
                    <h2 className="text-xl md:text-2xl font-bold text-slate-900">
                      Horaires de l&apos;établissement
                    </h2>
                    <p className="text-xs md:text-sm text-slate-500">
                      Organisation de la journée scolaire & accueil administratif
                    </p>
                  </div>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                  <div>
                    <h3 className="text-lg font-semibold mb-4 text-slate-900">
                      Heures de cours
                    </h3>
                    <div className="space-y-3 text-sm text-slate-700">
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Lundi au jeudi :</span>
                        <span>8h30 - 12h00 / 14h00 - 17h00</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">
                          Pause déjeuner (lun–jeu) :
                        </span>
                        <span>12h00 - 14h00</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Vendredi :</span>
                        <span>8h30 - 12h30</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">
                          Samedi &amp; dimanche :
                        </span>
                        <span>Pas de cours</span>
                      </div>
                    </div>
                  </div>

                  <div>
                    <h3 className="text-lg font-semibold mb-4 text-slate-900">
                      Accueil & administration
                    </h3>
                    <div className="space-y-3 text-sm text-slate-700">
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Lundi au jeudi :</span>
                        <span>8h30 - 17h00</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Vendredi :</span>
                        <span>8h30 - 12h30</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Samedi :</span>
                        <span>9h00 - 12h00</span>
                      </div>
                      <div className="flex items-center justify-between gap-3">
                        <span className="font-medium">Dimanche :</span>
                        <span>Fermé</span>
                      </div>
                    </div>
                  </div>
                </div>

                <div className="rounded-2xl bg-slate-50 p-4 md:p-5 border border-slate-100">
                  <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                    Note importante aux parents
                  </h3>
                  <p className="text-xs md:text-sm text-slate-700 leading-relaxed">
                    Les portes de l&apos;école ouvrent à{" "}
                    <span className="font-semibold">8h00</span> le matin. Les
                    cours débutent à{" "}
                    <span className="font-semibold">8h30</span> pour tous les
                    jours de classe (y compris le vendredi). Nous recommandons
                    que les élèves arrivent entre{" "}
                    <span className="font-semibold">8h00 et 8h20</span> afin
                    d&apos;être en classe à l&apos;heure. Une pause méridienne est
                    prévue de <span className="font-semibold">12h00 à 14h00</span>{" "}
                    du lundi au jeudi. En cas de retard ou d&apos;absence, merci
                    de prévenir le secrétariat par téléphone ou WhatsApp.
                  </p>
                </div>
              </div>
            </motion.div>
          </div>
        </section>

        {/* AUTRES INFORMATIONS PRATIQUES */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="max-w-3xl mx-auto text-center mb-10">
              <h2 className="text-2xl md:text-3xl font-bold font-serif text-slate-900 mb-3">
                Autres informations utiles
              </h2>
              <p className="text-sm md:text-base text-slate-600">
                Les détails complets seront publiés progressivement sur le site
                et dans l&apos;espace parents. Certaines sections sont indiquées
                comme <span className="font-semibold">“Bientôt”</span> en attendant
                leur mise à jour.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {/* Manuels scolaires */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.4 }}
                className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100 flex flex-col"
              >
                <div className="h-12 w-12 bg-pink-50 rounded-xl flex items-center justify-center mb-4 text-pink-500">
                  <Book className="h-6 w-6" />
                </div>
                <h3 className="text-lg md:text-xl font-bold mb-2 text-slate-900">
                  Manuels scolaires
                </h3>
                <p className="text-sm text-slate-600 mb-4 leading-relaxed">
                  La liste des manuels scolaires pour chaque niveau sera
                  disponible auprès du secrétariat et pourra être téléchargée
                  sur l&apos;espace parents.
                </p>
                <span className="inline-flex mt-auto self-start px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">
                  Bientôt
                </span>
              </motion.div>

              {/* Uniformes */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.45 }}
                className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100 flex flex-col"
              >
                <div className="h-12 w-12 bg-sky-50 rounded-xl flex items-center justify-center mb-4 text-sky-500">
                  <School className="h-6 w-6" />
                </div>
                <h3 className="text-lg md:text-xl font-bold mb-2 text-slate-900">
                  Uniformes
                </h3>
                <p className="text-sm text-slate-600 mb-4 leading-relaxed">
                  Le port de l&apos;uniforme est obligatoire pour tous les
                  élèves. Les modèles et points de vente seront communiqués aux
                  parents et affichés au sein de l&apos;établissement.
                </p>
                <span className="inline-flex mt-auto self-start px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">
                  Bientôt
                </span>
              </motion.div>

              {/* Transport scolaire */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5 }}
                className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100 flex flex-col"
              >
                <div className="h-12 w-12 bg-amber-50 rounded-xl flex items-center justify-center mb-4 text-amber-500">
                  <Info className="h-6 w-6" />
                </div>
                <h3 className="text-lg md:text-xl font-bold mb-2 text-slate-900">
                  Transport scolaire
                </h3>
                <p className="text-sm text-slate-600 mb-4 leading-relaxed">
                  Un service de transport scolaire est proposé. Les circuits,
                  points d&apos;arrêt et horaires détaillés sont définis en
                  fonction des besoins des familles. Pour plus d&apos;informations
                  et pour connaître les circuits disponibles, vous pouvez
                  contacter le secrétariat via WhatsApp au{" "}
                  <span className="font-semibold">07 07 64 94 91</span>.
                </p>
                <span className="inline-flex mt-auto self-start px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">
                  Infos & circuits : WhatsApp 07 07 64 94 91
                </span>
              </motion.div>
            </div>
          </div>
        </section>

        {/* PROCÉDURE D'INSCRIPTION */}
        <section className="py-16 bg-slate-50">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
              <div>
                <h2 className="text-2xl md:text-3xl font-bold font-serif text-slate-900 mb-2">
                  Procédure d&apos;inscription
                </h2>
                <p className="text-sm md:text-base text-slate-600 max-w-xl">
                  Le processus d&apos;inscription est simple et accompagné par
                  notre équipe administrative afin de répondre à toutes vos
                  questions.
                </p>
              </div>
              <div className="flex items-center gap-2 text-xs md:text-sm text-slate-500">
                <FileText className="h-4 w-4" />
                <span>Les documents détaillés seront disponibles bientôt.</span>
              </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
              {/* Étape 1 */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.4 }}
                className="bg-white rounded-3xl p-5 shadow-md border border-slate-100 flex flex-col"
              >
                <span className="text-xs font-semibold text-sky-500 mb-1">
                  Étape 1
                </span>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Prise de contact
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Les parents prennent contact avec le secrétariat pour se
                  renseigner sur les niveaux disponibles et les conditions
                  d&apos;inscription.
                </p>
              </motion.div>

              {/* Étape 2 */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.45 }}
                className="bg-white rounded-3xl p-5 shadow-md border border-slate-100 flex flex-col"
              >
                <span className="text-xs font-semibold text-sky-500 mb-1">
                  Étape 2
                </span>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Dépôt du dossier
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Le dossier d&apos;inscription (formulaire, pièces
                  administratives, bulletins...) est déposé auprès de
                  l&apos;administration.
                </p>
                <span className="inline-flex mt-2 self-start px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-[11px] font-semibold">
                  Liste détaillée : Bientôt
                </span>
              </motion.div>

              {/* Étape 3 */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5 }}
                className="bg-white rounded-3xl p-5 shadow-md border border-slate-100 flex flex-col"
              >
                <span className="text-xs font-semibold text-sky-500 mb-1">
                  Étape 3
                </span>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Entretien / Rencontre
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Selon le niveau, un entretien avec l&apos;élève et ses parents
                  peut être proposé afin de mieux connaître son parcours et ses
                  besoins.
                </p>
              </motion.div>

              {/* Étape 4 */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.55 }}
                className="bg-white rounded-3xl p-5 shadow-md border border-slate-100 flex flex-col"
              >
                <span className="text-xs font-semibold text-sky-500 mb-1">
                  Étape 4
                </span>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Validation & inscription
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Après validation du dossier et des places disponibles,
                  l&apos;inscription est confirmée et les modalités de paiement
                  sont communiquées.
                </p>
              </motion.div>
            </div>
          </div>
        </section>

        {/* FRAIS & PAIEMENTS + FAQ */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8 space-y-12">
            {/* Frais */}
            <div className="grid grid-cols-1 lg:grid-cols-[3fr,2fr] gap-10 items-stretch">
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5 }}
                className="bg-slate-50 rounded-3xl p-6 md:p-7 shadow-md border border-slate-100 flex flex-col"
              >
                <div className="flex items-center gap-3 mb-4">
                  <div className="h-10 w-10 rounded-2xl bg-emerald-50 flex items-center justify-center">
                    <CreditCard className="h-6 w-6 text-emerald-500" />
                  </div>
                  <div>
                    <h2 className="text-lg md:text-xl font-bold text-slate-900">
                      Frais de scolarité & modalités de paiement
                    </h2>
                    <p className="text-xs md:text-sm text-slate-500">
                      Informations indicatives – détails précis communiqués par
                      l&apos;administration.
                    </p>
                  </div>
                </div>

                <p className="text-sm text-slate-600 mb-4 leading-relaxed">
                  Les frais de scolarité varient en fonction du niveau
                  d&apos;enseignement (maternelle, primaire, collège, lycée).
                  Les modalités de paiement sont pensées pour offrir une certaine
                  flexibilité aux familles.
                </p>

                <ul className="space-y-2 text-sm text-slate-700 mb-4">
                  <li>• Paiement possible par trimestre ou par année.</li>
                  <li>• Réductions éventuelles pour fratries (frères / sœurs).</li>
                  <li>• Frais d&apos;inscription et de réinscription annuels.</li>
                </ul>

                <span className="inline-flex px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold self-start">
                  Détails des montants : Bientôt
                </span>
              </motion.div>

              {/* Petit encadré “Documents à prévoir” */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.55 }}
                className="bg-slate-50 rounded-3xl p-6 md:p-7 shadow-md border border-slate-100 flex flex-col justify-between"
              >
                <div>
                  <h3 className="text-lg font-bold mb-3 text-slate-900 flex items-center gap-2">
                    <FileText className="h-5 w-5 text-sky-500" />
                    Documents à prévoir
                  </h3>
                  <p className="text-sm text-slate-600 mb-3 leading-relaxed">
                    Une liste détaillée des documents nécessaires sera fournie
                    lors de la prise de contact avec le secrétariat.
                  </p>
                  <ul className="text-sm text-slate-700 space-y-1">
                    <li>• Pièces d&apos;identité de l&apos;élève et des parents</li>
                    <li>• Bulletins scolaires des années précédentes</li>
                    <li>• Photos d&apos;identité</li>
                    <li>• Certificats médicaux si nécessaire</li>
                  </ul>
                </div>
                <span className="inline-flex mt-4 px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold self-start">
                  Liste officielle : Bientôt
                </span>
              </motion.div>
            </div>

            {/* FAQ */}
            <div>
              <div className="flex items-center gap-2 mb-6">
                <HelpCircle className="h-5 w-5 text-sky-500" />
                <h2 className="text-xl md:text-2xl font-bold font-serif text-slate-900">
                  Questions fréquentes
                </h2>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.4 }}
                  className="bg-slate-50 rounded-2xl p-5 border border-slate-100"
                >
                  <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                    Comment obtenir plus de détails sur les horaires et les
                    frais ?
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Vous pouvez contacter directement le secrétariat par
                    téléphone ou vous rendre à l&apos;école aux heures
                    d&apos;accueil administratif. Les informations seront
                    également publiées sur l&apos;espace parents dès qu&apos;elles
                    seront finalisées.
                  </p>
                </motion.div>

                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.45 }}
                  className="bg-slate-50 rounded-2xl p-5 border border-slate-100"
                >
                  <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                    Est-ce que le transport couvre tous les quartiers ?
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Les circuits de transport sont définis en fonction des
                    demandes des familles. Lors de l&apos;inscription, vous
                    pourrez préciser votre zone d&apos;habitation, et l&apos;école
                    vous indiquera les possibilités disponibles.
                  </p>
                </motion.div>

                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.5 }}
                  className="bg-slate-50 rounded-2xl p-5 border border-slate-100"
                >
                  <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                    Quand les listes de fournitures seront-elles disponibles ?
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Les listes de fournitures et de manuels sont généralement
                    publiées avant la rentrée scolaire. Elles seront accessibles
                    sur l&apos;espace parents et affichées au niveau du
                    secrétariat.
                  </p>
                </motion.div>

                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.55 }}
                  className="bg-slate-50 rounded-2xl p-5 border border-slate-100"
                >
                  <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                    Comment être informé des mises à jour ?
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Les mises à jour importantes sont communiquées via
                    l&apos;espace parents, les affichages à l&apos;école et, le
                    cas échéant, par SMS ou appel téléphonique pour les
                    informations urgentes.
                  </p>
                </motion.div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </Layout>
  );
};

export default InfosPratiques;
