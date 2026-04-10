import React from "react";
import Layout from "../components/layout/Layout";
import ContactForm from "../components/common/ContactForm";
import {
  MapPin,
  Phone,
  Mail,
  Clock,
  MessageCircleMore,
  PhoneCall,
} from "lucide-react";
import { motion } from "framer-motion";

const Contact = () => {
  return (
    <Layout>
      <div className="pt-24 md:pt-28 bg-slate-50 pb-16">
        {/* HERO CONTACT */}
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
                  NOUS CONTACTER
                </p>
                <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">
                  Restons en contact
                </h1>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-3">
                  Une question sur les inscriptions, les horaires, le transport
                  ou la vie scolaire ? L&apos;équipe du Groupe Scolaire{" "}
                  <span className="text-pink-500 font-semibold">Achbal</span>{" "}
                  <span className="text-sky-500 font-semibold">Ryad</span> est
                  à votre écoute.
                </p>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed">
                  Remplissez le formulaire, appelez-nous ou écrivez-nous :
                  nous reviendrons vers vous dans les plus brefs délais.
                </p>

                {/* Contact rapide (chips) */}
                <div className="mt-6 flex flex-wrap gap-3 text-xs md:text-sm">
                  <a
                    href="tel:+212707649491"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-slate-100 text-slate-800 hover:-translate-y-0.5 hover:shadow-md transition"
                  >
                    <PhoneCall className="h-4 w-4 text-sky-500" />
                    Appel direct
                  </a>
                  <a
                    href="mailto:ryadachbal@gmail.com"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-slate-100 text-slate-800 hover:-translate-y-0.5 hover:shadow-md transition"
                  >
                    <Mail className="h-4 w-4 text-pink-500" />
                    Envoyer un email
                  </a>
                  <a
                    href="https://wa.me/212707649491"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 text-white shadow-sm hover:bg-emerald-600 hover:-translate-y-0.5 transition"
                  >
                    <MessageCircleMore className="h-4 w-4" />
                    WhatsApp
                  </a>
                </div>
              </motion.div>

              {/* Carte résumé contact */}
              <motion.div
                initial={{ opacity: 0, x: 25 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="relative"
              >
                <div className="absolute -top-6 -right-6 h-20 w-20 rounded-full bg-pink-200/60 blur-2xl" />
                <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-sky-200/60 blur-3xl" />

                <div className="relative rounded-3xl bg-white/85 backdrop-blur-xl shadow-xl border border-white/70 p-6 md:p-7 space-y-4">
                  <h2 className="text-sm font-semibold text-slate-900">
                    Coordonnées principales
                  </h2>

                  <div className="space-y-3 text-xs md:text-sm text-slate-700">
                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-sky-50 flex items-center justify-center">
                        <MapPin className="h-4 w-4 text-sky-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Adresse
                        </p>
                        <p>GGHH+57, Titt Mellilen Casablanca</p>
                      </div>
                    </div>

                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-pink-50 flex items-center justify-center">
                        <Phone className="h-4 w-4 text-pink-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Téléphone
                        </p>
                        <p>+212 707-64-94-91</p>
                        <p>+212 522-51-07-13</p>
                      </div>
                    </div>

                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <Mail className="h-4 w-4 text-emerald-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Email
                        </p>
                        <p>ryadachbal@gmail.com</p>
                      </div>
                    </div>

                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-amber-50 flex items-center justify-center">
                        <Clock className="h-4 w-4 text-amber-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Horaires
                        </p>
                        <p>Lundi - Vendredi : 09:00 - 17:00</p>
                        <p>Mercredi : 09:00 - 13:00</p>
                        <p>Samedi - Dimanche : Fermé</p>
                      </div>
                    </div>
                  </div>

                  <p className="text-[11px] text-slate-500 border-t border-slate-100 pt-3">
                    Pour toute demande urgente, privilégiez l&apos;appel
                    téléphonique ou WhatsApp.
                  </p>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* SECTION FORM + INFO + MAP */}
        <section className="py-14 md:py-16">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="grid grid-cols-1 lg:grid-cols-[3fr,2fr] gap-10 items-start">
              {/* Formulaire */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="bg-white rounded-3xl shadow-md border border-slate-100 p-6 md:p-8"
              >
                <h2 className="text-xl md:text-2xl font-bold text-slate-900 mb-2">
                  Formulaire de contact
                </h2>
                <p className="text-xs md:text-sm text-slate-600 mb-6">
                  Remplissez ce formulaire pour toute demande d&apos;information,
                  de prise de rendez-vous ou question relative à la scolarité
                  de votre enfant.
                </p>

                <ContactForm />
              </motion.div>

              {/* Infos + map */}
              <div className="space-y-6">
                {/* Blocs infos */}
                <motion.div
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.6, delay: 0.1 }}
                  className="bg-white rounded-3xl shadow-md border border-slate-100 p-6 md:p-7 space-y-4"
                >
                  <h2 className="text-lg md:text-xl font-bold text-slate-900 mb-1">
                    Nous rendre visite
                  </h2>
                  <p className="text-sm text-slate-600 mb-3">
                    L&apos;école est située dans un quartier accessible, avec un
                    environnement sécurisé et adapté aux élèves.
                  </p>

                  <div className="space-y-3 text-sm text-slate-700">
                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-sky-50 flex items-center justify-center">
                        <MapPin className="h-4 w-4 text-sky-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Adresse
                        </p>
                        <p>GGHH+57, Titt Mellilen Casablanca</p>
                      </div>
                    </div>

                    <div className="flex gap-3">
                      <div className="h-9 w-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <Clock className="h-4 w-4 text-emerald-500" />
                      </div>
                      <div>
                        <p className="font-semibold text-slate-900 text-xs">
                          Accueil des parents
                        </p>
                        <p>Lundi - Vendredi : 09:00 - 17:00</p>
                        <p>Mercredi : 09:00 - 13:00</p>
                      </div>
                    </div>
                  </div>

                  <a
                    href="https://www.google.com/maps/search/?api=1&query=GGHH%2B57%2C+Titt+Mellilen+Casablanca"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center justify-center px-4 py-2 rounded-full bg-gradient-to-r from-sky-400 to-pink-500 text-white text-xs md:text-sm font-semibold hover:from-sky-500 hover:to-pink-600 transition-all shadow-sm mt-2"
                  >
                    Ouvrir dans Google Maps
                  </a>
                </motion.div>

                {/* Map style bloc (placeholder propre) */}
                <motion.div
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.6, delay: 0.15 }}
                  className="rounded-3xl overflow-hidden shadow-md border border-slate-100 bg-slate-900/90 text-white p-5 md:p-6 flex flex-col justify-between min-h-[220px]"
                >
                  <div>
                    <p className="text-xs uppercase tracking-[0.25em] text-slate-300 mb-2">
                      LOCALISATION
                    </p>
                    <h3 className="text-lg md:text-xl font-bold mb-2">
                      Groupe Scolaire Achbal Ryad
                    </h3>
                    <p className="text-xs md:text-sm text-slate-200 mb-3">
                      Vous pouvez utiliser la localisation Google Maps comme
                      point de repère pour organiser votre trajet.
                    </p>
                  </div>
                  <p className="text-[11px] text-slate-400">
                    Une carte interactive sera intégrée bientôt pour faciliter
                    encore plus votre visite.
                  </p>
                </motion.div>
              </div>
            </div>
          </div>
        </section>

        {/* SECTION POURQUOI NOUS CONTACTER + MINI FAQ */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="max-w-3xl mx-auto text-center mb-10">
              <h2 className="text-2xl md:text-3xl font-bold font-serif text-slate-900 mb-3">
                Pourquoi nous contacter ?
              </h2>
              <p className="text-sm md:text-base text-slate-600">
                Que ce soit pour une première prise de contact, une question
                spécifique ou un suivi de dossier, nous sommes là pour vous
                accompagner à chaque étape.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
              <div className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100">
                <p className="text-xs font-semibold text-sky-500 mb-1 uppercase tracking-wide">
                  Inscriptions
                </p>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Renseignements & suivi
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Pour connaître les niveaux disponibles, les conditions
                  d&apos;inscription ou suivre un dossier déjà déposé.
                </p>
              </div>

              <div className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100">
                <p className="text-xs font-semibold text-pink-500 mb-1 uppercase tracking-wide">
                  Vie scolaire
                </p>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Horaires, activités, examens
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Pour toute question liée à l&apos;emploi du temps, aux
                  activités parascolaires ou aux périodes d&apos;évaluation.
                </p>
              </div>

              <div className="bg-slate-50 rounded-3xl p-6 shadow-md border border-slate-100">
                <p className="text-xs font-semibold text-emerald-500 mb-1 uppercase tracking-wide">
                  Logistique
                </p>
                <h3 className="text-sm md:text-base font-bold mb-2 text-slate-900">
                  Transport & suivi quotidien
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Pour le transport scolaire, les absences, les retards ou toute
                  information pratique liée au quotidien de votre enfant.
                </p>
              </div>
            </div>

            {/* Mini FAQ */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div className="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                  Sous quel délai vais-je recevoir une réponse ?
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  L&apos;équipe administrative fait de son mieux pour répondre
                  dans un délai de 24 à 48 heures ouvrables. Pour les demandes
                  urgentes, nous recommandons l&apos;appel téléphonique.
                </p>
              </div>

              <div className="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                <h3 className="text-sm md:text-base font-semibold mb-2 text-slate-900">
                  Puis-je venir sans rendez-vous ?
                </h3>
                <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                  Il est préférable de nous appeler avant de vous déplacer,
                  surtout en période d&apos;inscription. Cela permet de vous
                  assurer de la disponibilité de l&apos;équipe concernée.
                </p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </Layout>
  );
};

export default Contact;
