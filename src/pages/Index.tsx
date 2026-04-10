import React, { useState, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";
import Hero from "../components/home/Hero";
import QuizParents from "../components/home/QuizParents";
import guidePdf from "@/assets/guide-inscription-achbal-ryad-final.pdf";
import { HeartHandshake, MessageCircle, BookOpenCheck } from "lucide-react";
import SpellingBeeQuarterfinal from "@/components/SpellingBeeQuarterfinal";
import ClassCouncilsSection from "@/components/ClassCouncilsSection";
import RamadanTajwidCompetition from "@/components/RamadanTajwidCompetition";

// 🖼️ Images galerie
import classroomImg from "@/assets/classroom.jpg";
import activitiesImg from "@/assets/Activités_1.jpg";
import outingsImg from "@/assets/outings.jpg";
import ceremonyImg from "@/assets/ceremony.jpg";
import galleryMainImg from "@/assets/robotique.jpg";

// Variants بسيطين و خفاف
const sectionFade = {
  hidden: { opacity: 0, y: 32 },
  visible: {
    opacity: 1,
    y: 0,
    transition: {
      duration: 0.6,
      ease: [0.16, 1, 0.3, 1] as [number, number, number, number],
    },
  },
};

const classCouncils = [
  { level: "2AC", president: "ريحانة شالبي", vice: "غالب مريم" },
  { level: "1AC", president: "صفادي ياسين", vice: "البدوي عمران" },
  { level: "6CE", president: "الشويلي آدم", vice: "بكر بنعلال" },
  { level: "2CM", president: "الحيمر حمزة", vice: "الغوزية جنات" },
  { level: "1CE", president: "دينانة ريتاج", vice: "غسان سلمان" },
  { level: "2CE", president: "آلء متفاطن", vice: "بنعلال عدنان" },
  { level: "1CM", president: "نافع عدنان", vice: "العور سعيدة" },
];

const cardFade = {
  hidden: { opacity: 0, y: 24 },
  visible: {
    opacity: 1,
    y: 0,
    transition: {
      duration: 0.45,
      ease: [0.16, 1, 0.3, 1] as [number, number, number, number],
    },
  },
};

// الجُمل اللي غادي يدورو فـ CTA الأخير
const ctaHighlights = [
  {
    title: "Encadrement attentif",
    desc: "Une équipe disponible et à l’écoute des élèves et des familles.",
  },
  {
    title: "Cadre sécurisé",
    desc: "Un environnement serein, motivant et respectueux.",
  },
  {
    title: "Lien avec les familles",
    desc: "Communication continue et accompagnement rapproché.",
  },
];

// عناصر Galerie (للكروت اللي على اليمين)
const galleryItems = [
  {
    title: "Vie de classe",
    desc: "Moments de travail en groupe, projets et activités en classe.",
    label: "Apprentissages",
  },
  {
    title: "Activités parascolaires",
    desc: "Clubs, ateliers artistiques et sportifs pour développer les talents.",
    label: "Clubs",
  },
  {
    title: "Sorties pédagogiques",
    desc: "Découvertes, visites et expériences en dehors de la classe.",
    label: "Sorties",
  },
];

// Actualités rapides
const newsItems = [
  {
    title: "Pré-inscriptions 2025–2026 ouvertes",
    date: "Mars 2025",
    tag: "Inscriptions",
    desc: "Les familles peuvent déposer leurs dossiers pour la prochaine rentrée. Places limitées par niveau.",
  },
  {
    title: "Journée portes ouvertes",
    date: "Avril 2025",
    tag: "Événement",
    desc: "Visite guidée de l’établissement, rencontre avec l’équipe pédagogique et présentation du projet d’école.",
  },
  {
    title: "Lancement des clubs 2024–2025",
    date: "Février 2025",
    tag: "Vie scolaire",
    desc: "Clubs scientifiques, artistiques, sportifs et lecture : une offre riche pour épanouir les élèves.",
  },
];



const Index = () => {
  const [currentHighlight, setCurrentHighlight] = useState(0);

  useEffect(() => {
    const interval = setInterval(
      () =>
        setCurrentHighlight((prev) => (prev + 1) % ctaHighlights.length),
      4000
    );
    return () => clearInterval(interval);
  }, []);

  return (
    <main className="relative bg-slate-50 min-h-screen overflow-hidden pt-24 md:pt-28">
      {/* خلفية هادئة */}
      <div className="pointer-events-none absolute inset-0 -z-10">
        <div className="absolute -top-40 -left-24 h-72 w-72 rounded-full bg-sky-300/20 blur-3xl" />
        <div className="absolute top-1/3 -right-24 h-72 w-72 rounded-full bg-amber-300/20 blur-3xl" />
        <div className="absolute bottom-0 inset-x-0 h-40 bg-gradient-to-t from-white to-transparent" />
      </div>
      
      {/* HERO */}
      <Hero />
      <ClassCouncilsSection />
      <SpellingBeeQuarterfinal />
      <RamadanTajwidCompetition />
      {/* SECTION 1 : Présentation rapide */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 py-10 md:py-14"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <div className="grid gap-8 grid-cols-1 md:grid-cols-[3fr,2fr] items-center">
          <motion.div className="space-y-4" variants={cardFade}>
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900">
              Une école au cœur de Ryad, tournée vers l’avenir
            </h2>
            <p className="text-sm md:text-base text-slate-600 leading-relaxed">
              Le Groupe Scolaire Achbal Ryad accompagne les élèves de la
              maternelle au lycée dans un cadre pédagogique moderne, bienveillant
              et exigeant. Nous mettons l’accent sur les langues, les compétences
              numériques, la créativité et le développement personnel.
            </p>
            <p className="text-sm md:text-base text-slate-600 leading-relaxed">
              Grâce à une équipe éducative engagée et des infrastructures
              adaptées, nous offrons un environnement propice à l’apprentissage,
              à l’autonomie et à l’épanouissement de chaque enfant.
            </p>
          </motion.div>

          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-gradient-to-br from-sky-100 via-pink-50 to-amber-50 p-6 shadow-md border border-white/70 backdrop-blur-sm"
          >
            <h3 className="text-lg font-semibold text-slate-900 mb-3">
              Chiffres clés
            </h3>

            <div className="grid grid-cols-2 gap-4 text-sm">
              {[
                { label: "Taux de réussite", value: "100%" },
                { label: "Élèves accompagnés", value: "400+" },
                { label: "Clubs & ateliers", value: "20+" },
                { label: "Langues d'enseignement", value: "Ar / Fr / En" },
              ].map((item) => (
                <motion.div
                  key={item.label}
                  whileHover={{ y: -4 }}
                  className="rounded-2xl bg-white/85 p-3 shadow-sm transition-transform duration-200"
                >
                  <div className="text-xs text-slate-500">{item.label}</div>
                  <div className="text-xl font-bold text-slate-900">
                    {item.value}
                  </div>
                </motion.div>
              ))}
            </div>
          </motion.div>
        </div>
      </motion.section>






      {/* SECTION 2 : Parcours complet */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-10 md:pb-14"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <h2 className="text-2xl md:text-3xl font-bold text-slate-900 mb-2 text-center">
          Un parcours complet de la maternelle au lycée
        </h2>

        <p className="text-sm md:text-base text-slate-600 text-center max-w-2xl mx-auto mb-8">
          Chaque cycle est pensé pour répondre aux besoins de l&apos;élève à chaque
          étape, avec une progression harmonieuse et cohérente.
        </p>

        <div className="grid gap-6 md:grid-cols-4">
          {[
            {
              title: "Maternelle",
              desc: "Éveil, motricité, jeux éducatifs et premières découvertes.",
              color: "from-emerald-400/90 to-teal-400/80",
            },
            {
              title: "Primaire",
              desc: "Maîtrise des fondamentaux, projets ludiques et lecture.",
              color: "from-sky-400/90 to-indigo-400/80",
            },
            {
              title: "Collège",
              desc: "Structuration des savoirs et accompagnement personnalisé.",
              color: "from-violet-400/90 to-fuchsia-400/80",
            },
            {
              title: "Lycée",
              desc: "Préparation au baccalauréat et à l&apos;enseignement supérieur.",
              color: "from-amber-400/90 to-rose-400/80",
            },
          ].map((item) => (
            <motion.div
              key={item.title}
              variants={cardFade}
              whileHover={{ y: -6, scale: 1.01 }}
              className={`rounded-2xl bg-gradient-to-br ${item.color} text-white p-4 shadow-md flex flex-col justify-between`}
            >
              <div>
                <h3 className="text-lg font-semibold mb-2">{item.title}</h3>
                <p className="text-xs md:text-sm text-slate-50/90">
                  {item.desc}
                </p>
              </div>
            </motion.div>
          ))}
        </div>
      </motion.section>

      {/* SECTION 3 : Vie scolaire & Parents (général) */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-10 md:pb-14"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <div className="grid gap-8 md:grid-cols-2 items-stretch">
          {/* Vie scolaire */}
          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-md border border-slate-100 p-6 flex flex-col"
          >
            <h2 className="text-xl md:text-2xl font-bold text-slate-900 mb-3">
              Vie scolaire dynamique
            </h2>

            <p className="text-sm md:text-base text-slate-600 leading-relaxed mb-4">
              Nous proposons une vie scolaire riche, avec des événements
              culturels, scientifiques, sportifs et artistiques tout au long de
              l&apos;année.
            </p>

            <ul className="space-y-2 text-sm text-slate-600">
              <li>• Clubs scientifiques, artistiques et sportifs</li>
              <li>• Sorties et voyages pédagogiques</li>
              <li>• Olympiades, concours et projets interdisciplinaires</li>
              <li>• Journées nationales & internationales</li>
            </ul>
          </motion.div>

          {/* Proche des parents */}
          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-gradient-to-br from-sky-100 via-pink-100 to-amber-100 p-6 shadow-md border border-white flex flex-col justify-between"
          >
            <div>
              <h2 className="text-xl md:text-2xl font-bold text-slate-900 mb-3">
                Une école proche des parents
              </h2>

              <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-4">
                Nous accordons une grande importance à la communication avec les
                familles : réunions régulières, entretiens individuels et échanges
                permanents avec l&apos;équipe pédagogique pour suivre le parcours de
                chaque élève.
              </p>
            </div>

            <div className="flex flex-wrap gap-3 mt-2">
              <motion.a
                href={guidePdf}
                target="_blank"
                rel="noopener noreferrer"
                download="guide-inscription-achbal-ryad.pdf"
                whileHover={{ y: -2 }}
                whileTap={{ scale: 0.97 }}
                className="rounded-full border border-slate-900/30 bg-white/80 backdrop-blur px-5 py-2 text-sm font-medium text-slate-900 shadow-sm hover:bg-slate-900/5 transition inline-flex items-center justify-center"
              >
                Télécharger le guide d&apos;inscription
              </motion.a>
            </div>
          </motion.div>
        </div>
      </motion.section>

      {/* SECTION 4 : Galerie Photos – بالصور الحقيقية */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-10 md:pb-14"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.2 }}
        variants={sectionFade}
      >
        <motion.div
          variants={cardFade}
          className="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white shadow-2xl border border-slate-800 overflow-hidden"
        >
          {/* Header */}
          <div className="px-6 md:px-8 pt-6 md:pt-8 pb-4 flex flex-col md:flex-row md:items-end md:justify-between gap-3 border-b border-slate-800/70">
            <div>
              <h2 className="text-2xl md:text-3xl font-bold">
                Galerie photos & temps forts
              </h2>
              <p className="text-sm md:text-base text-slate-300 mt-1 max-w-xl">
                Découvrez quelques moments de vie scolaire au sein du Groupe
                Scolaire Achbal Ryad : classes, activités, clubs et cérémonies.
              </p>
            </div>
            <div className="flex flex-wrap gap-2 text-xs md:text-sm">
              <span className="inline-flex items-center rounded-full bg-sky-500/15 text-sky-200 px-3 py-1 border border-sky-500/40">
                📸 Photos du quotidien
              </span>
              <span className="inline-flex items-center rounded-full bg-emerald-500/15 text-emerald-200 px-3 py-1 border border-emerald-500/40">
                🎉 Événements & clubs
              </span>
            </div>
          </div>

          {/* Contenu */}
          <div className="px-6 md:px-8 py-6 md:py-8 grid gap-6 md:grid-cols-3 items-stretch">
            {/* Carte principale مع الصور */}
            <motion.div
              whileHover={{ y: -4, scale: 1.01 }}
              transition={{ type: "spring", stiffness: 220, damping: 18 }}
              className="md:col-span-2 rounded-2xl bg-slate-900/70 border border-slate-700 shadow-xl overflow-hidden"
            >
              <div className="grid md:grid-cols-[3fr,2fr] gap-4 h-full p-4 md:p-5">
                {/* صور على اليسار */}
                <div className="flex flex-col gap-3">
                  <div className="rounded-2xl overflow-hidden aspect-video">
                    <img
                      src={galleryMainImg}
                      alt="Ambiance générale de l'école"
                      className="h-full w-full object-cover"
                    />
                  </div>
                  <div className="grid grid-cols-3 gap-3">
                    <div className="rounded-2xl overflow-hidden aspect-[4/3]">
                      <img
                        src={classroomImg}
                        alt="Vie de classe"
                        className="h-full w-full object-cover"
                      />
                    </div>
                    <div className="rounded-2xl overflow-hidden aspect-[4/3]">
                      <img
                        src={activitiesImg}
                        alt="Activités parascolaires"
                        className="h-full w-full object-cover"
                      />
                    </div>
                    <div className="rounded-2xl overflow-hidden aspect-[4/3]">
                      <img
                        src={ceremonyImg}
                        alt="Cérémonies & événements"
                        className="h-full w-full object-cover"
                      />
                    </div>
                  </div>
                </div>

                {/* Texte على اليمين */}
                <div className="flex flex-col justify-between gap-3">
                  <div className="flex items-center justify-between text-xs text-slate-100/80">
                    <span className="inline-flex items-center gap-1 rounded-full bg-black/30 px-3 py-1">
                      <span className="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse" />
                      Vie de l&apos;école
                    </span>
                    <span className="text-[11px] uppercase tracking-wide text-slate-100/70">
                      Moments sélectionnés
                    </span>
                  </div>

                  <div className="space-y-2 md:space-y-3">
                    <h3 className="text-lg md:text-2xl font-semibold">
                      Ambiance de classe & projets des élèves
                    </h3>
                    <p className="text-xs md:text-sm text-slate-100/85">
                      Ateliers en petits groupes, présentations, travaux de
                      groupe et activités ludiques rythment le quotidien des
                      élèves dans un cadre chaleureux et structuré.
                    </p>

                    <div className="flex flex-wrap gap-2 text-[11px] md:text-xs text-slate-100/80">
                      <span className="inline-flex items-center rounded-full bg-black/35 px-2.5 py-1">
                        Maternelle & Primaire
                      </span>
                      <span className="inline-flex items-center rounded-full bg-black/35 px-2.5 py-1">
                        Projets d&apos;expression
                      </span>
                      <span className="inline-flex items-center rounded-full bg-black/35 px-2.5 py-1">
                        Ateliers en groupe
                      </span>
                      <span className="inline-flex items-center rounded-full bg-black/35 px-2.5 py-1">
                        Sorties pédagogiques
                      </span>
                    </div>
                  </div>

                  <p className="mt-2 text-[11px] md:text-xs text-slate-100/70">
                    💡 Vous pourrez mettre à jour ces photos régulièrement pour
                    refléter la vie de l&apos;école tout au long de l&apos;année.
                  </p>
                </div>
              </div>
            </motion.div>

            {/* Colonne droite : 3 cartes أنيقة */}
            <div className="space-y-4 md:space-y-5">
              {galleryItems.map((item, index) => (
                <motion.div
                  key={item.title}
                  variants={cardFade}
                  whileHover={{ y: -3, scale: 1.01 }}
                  transition={{
                    type: "spring",
                    stiffness: 260,
                    damping: 18,
                    delay: index * 0.05,
                  }}
                  className="rounded-2xl bg-slate-900/60 border border-slate-700/80 p-4 flex gap-3 items-start shadow-md"
                >
                  <div className="mt-0.5">
                    <div className="h-9 w-9 rounded-xl bg-gradient-to-br from-sky-400/70 via-indigo-400/70 to-pink-400/70 flex items-center justify-center text-[11px] font-semibold">
                      #{index + 1 < 10 ? `0${index + 1}` : index + 1}
                    </div>
                  </div>
                  <div className="space-y-1">
                    <p className="text-[11px] uppercase tracking-wide text-slate-300/80">
                      {item.label}
                    </p>
                    <h3 className="text-sm md:text-base font-semibold">
                      {item.title}
                    </h3>
                    <p className="text-xs md:text-sm text-slate-300/90">
                      {item.desc}
                    </p>
                  </div>
                </motion.div>
              ))}
            </div>
          </div>

          {/* Footer صغير */}
          <div className="px-6 md:px-8 pb-5 md:pb-6 pt-1 border-t border-slate-800/70 text-[11px] md:text-xs text-slate-300/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-2">
            <p>
              🎞 Cette galerie met en valeur vos{" "}
              <span className="font-semibold">photos réelles</span> : fêtes,
              sorties, clubs, remises de prix…
            </p>
            <p className="text-slate-400/90">
              Mise à jour facile via l&apos;administration du site.
            </p>
          </div>
        </motion.div>
      </motion.section>

      {/* SECTION 5 : Actualités rapides */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-10 md:pb-14"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <div className="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-5">
          <div>
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900">
              Actualités du Groupe Scolaire
            </h2>
            <p className="text-sm md:text-base text-slate-600 mt-1 max-w-xl">
              Restez informés des dates importantes, événements et nouveautés de
              l&apos;établissement.
            </p>
          </div>
          <p className="text-xs md:text-sm text-slate-400">
            🕒 Informations indicatives – peuvent être adaptées chaque année.
          </p>
        </div>

        <div className="grid gap-4 md:grid-cols-3">
          {newsItems.map((news) => (
            <motion.div
              key={news.title}
              variants={cardFade}
              className="rounded-2xl bg-white shadow-sm border border-slate-100 p-4 flex flex-col justify-between"
            >
              <div>
                <div className="flex items-center justify-between mb-1.5">
                  <span className="inline-flex items-center rounded-full bg-sky-50 px-2 py-0.5 text-[11px] text-sky-700 font-medium">
                    {news.tag}
                  </span>
                  <span className="text-[11px] text-slate-400">
                    {news.date}
                  </span>
                </div>
                <h3 className="text-sm md:text-base font-semibold text-slate-900 mb-1">
                  {news.title}
                </h3>
                <p className="text-xs md:text-sm text-slate-600">
                  {news.desc}
                </p>
              </div>
              <p className="mt-3 text-[11px] text-slate-400">
                Pour plus d&apos;infos, contactez l&apos;administration.
              </p>
            </motion.div>
          ))}
        </div>
      </motion.section>

      {/* SECTION 6 : Espace Parents + Quiz – version améliorée */}
      <motion.section
        id="espace-parents"
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-12 md:pb-16"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <motion.div
          variants={cardFade}
          className="rounded-3
::contentReference[oaicite:0]{index=0}
          bg-gradient-to-br from-sky-50 via-white to-pink-50 shadow-md border border-slate-100 p-6 md:p-10"
        >
          {/* Header */}
          <div className="text-center max-w-3xl mx-auto mb-8">
            <p className="inline-flex items-center gap-2 rounded-full bg-sky-100/70 text-sky-800 px-4 py-1 text-xs md:text-sm mb-3">
              🤝 Partenariat école–famille / شراكة مدرسة–أسرة
            </p>
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3">
              Espace Parents / فضاء الآباء
            </h2>
            <p className="text-sm md:text-base text-slate-600">
              حضور الآباء ومواكبتهم اليومية للأطفال كيعطي قوة حقيقية لمسار التلميذ
              فهاذ الفضاء، كنقترحو عليكم أفكار بسيطة وعملية باش تعاونوا ولادكم
              في الدراسة وتنظيم حياتهم اليومية
            </p>
          </div>

          <div className="grid gap-10 md:grid-cols-[3fr,2fr] items-start">
            {/* Colonne gauche : contenu pédagogique للآباء */}
            <div className="space-y-6 text-sm md:text-base text-slate-700">
              {/* 3 piliers للآباء */}
              <div className="grid gap-4 md:grid-cols-3">
                <div className="rounded-2xl bg-white/90 border border-sky-100 p-4 shadow-sm">
                  <div className="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                    <HeartHandshake className="h-5 w-5" />
                  </div>
                  <h3 className="text-sm font-semibold text-slate-900 mb-1">
                    حضور واطمئنان
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600">
                    وجودكم اليومي، ولو غير بدقائق قليلة، كيخلي الطفل يحس بالأمان
                    والثقة في نفسه
                  </p>
                </div>

                <div className="rounded-2xl bg-white/90 border border-emerald-100 p-4 shadow-sm">
                  <div className="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <MessageCircle className="h-5 w-5" />
                  </div>
                  <h3 className="text-sm font-semibold text-slate-900 mb-1">
                    حوار هادئ
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600">
                    الكلام مع طفلكم على يومه الدراسي بلا توبيخ أو ضغط كيساعده
                    يشارككم مخاوفه ونجاحاته
                  </p>
                </div>

                <div className="rounded-2xl bg-white/90 border border-pink-100 p-4 shadow-sm">
                  <div className="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-pink-100 text-pink-600">
                    <BookOpenCheck className="h-5 w-5" />
                  </div>
                  <h3 className="text-sm font-semibold text-slate-900 mb-1">
                    متابعة ذكية
                  </h3>
                  <p className="text-xs md:text-sm text-slate-600">
                    المراقبة ماشي عقاب، بل مساعدة: تنظيم الواجبات، تشجيع القراءة،
                    والسؤال عن الصعوبات
                  </p>
                </div>
              </div>

              {/* Liste de conseils */}
              <div className="space-y-3">
                <h3 className="text-base md:text-lg font-semibold text-slate-900">
                  نصائح بسيطة لمواكبة طفلكم يومياً
                </h3>
                <ul className="space-y-2 text-sm md:text-base text-slate-700">
                  <li>
                  خصِّصوا 10 إلى 15 دقيقة يوميًا للحديث مع طفلِكم عمّا تَعلَّمه في القسم.للحديث مع طفلكم عن ما تعلمه في القسم -
                  </li>
                  <li>راجِعوا الدفاتر والواجبات بنبرةٍ مشجِّعة وبعيدةٍ عن المقارنة مع الآخرين -
                  </li>
                  <li>
                  تواصَلوا مع الأستاذ أو الإدارة متى لاحظتم أيَّ صعوبة بدل الانتظار إلى نهاية الدورة -
                  </li>
                  <li> شجِّعوا طفلَكم على القراءة، وطرح الأسئلة، والتجربة حتى خارج الواجبات المدرسية -
                  </li>
                </ul>
              </div>

              {/* Boîte info / tip */}
              <div className="rounded-2xl bg-slate-900 text-slate-50 p-4 md:p-5 flex flex-col md:flex-row gap-3 items-start md:items-center">
                <div className="shrink-0 rounded-xl bg-slate-800/80 px-3 py-1 text-xs font-semibold">
                  💡 نقطة مهمة
                </div>
                <div className="text-xs md:text-sm leading-relaxed">
                  <p className="mb-1">
                  لا تُقارِنوا طفلكم بزملائه، فكلُّ طفلٍ له وتيرتُهُ الخاصّةُ في التعلُّم
                  </p>
                  <p className="text-slate-200/90">
                  ركِّزوا على التقدُّمِ الصغير الذي يُحقِّقُهُ يومًا بعد يوم، فالمدرسةُ تُرافِقُكم في هذا المسار عبرَ فريقٍ تربويٍّ وحياةٍ مدرسيةٍ منفتحةٍ دائمًا على الحوار
                  </p>
                </div>
              </div>
            </div>

            {/* Colonne droite : Quiz + bloc توضيحي */}
            <div className="space-y-4">
              <div className="rounded-2xl bg-white/90 border border-sky-100 shadow-lg p-4 md:p-6">
                <div className="mb-3 flex items-center justify-between gap-2">
                  <div>
                    <h3 className="text-base md:text-lg font-semibold text-slate-900">
                      🧩 Petit quiz pour les parents
                    </h3>
                    <p className="text-xs md:text-sm text-slate-600">
                      جاوبوا على الأسئلة وشوفوا شحال أنتم مستعدين لمواكبة طفلكم في
                      الدخول المدرسي
                    </p>
                  </div>
                  <span className="hidden md:inline-flex rounded-full bg-sky-50 text-sky-700 px-3 py-1 text-xs font-medium border border-sky-100">
                    5 questions · 2 minutes
                  </span>
                </div>

                <QuizParents />
              </div>

              <div className="rounded-2xl bg-sky-50 border border-sky-100 p-4 text-xs md:text-sm text-slate-700">
                <p className="font-semibold mb-1 text-slate-900">
                  كيفاش يمكنكم التواصل معنا؟
                </p>
                <p className="mb-1">
                  • لقاءات دورية مع الأساتذة والإدارة طيلة السنة الدراسية
                </p>
                <p className="mb-1">
                  • إمكانية حجز موعد مسبقاً عبر الهاتف أو عن طريق صفحة التواصل في
                  الموقع
                </p>
                <p className="text-slate-500 mt-1">
                  باب الإدارة مفتوح دائماً لاستقبال اقتراحاتكم وأسئلتكم
                </p>
              </div>
            </div>
          </div>
        </motion.div>
      </motion.section>

      {/* SECTION 7 : Centre de téléchargements */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-12 md:pb-16"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <h2 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3 text-center">
          📥 Espace documents à télécharger
        </h2>
        <p className="text-sm md:text-base text-slate-600 text-center max-w-2xl mx-auto mb-8">
          Retrouvez ici les documents essentiels liés à la scolarité au sein du
          Groupe Scolaire Achbal Ryad.
        </p>

        <div className="grid gap-6 md:grid-cols-3">
          {/* مؤقتاً كنستعمل guidePdf حتى تحط reglementPdf الحقيقي */}
          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5 flex flex-col justify-between"
          >
            <div>
              <h3 className="text-lg font-semibold text-slate-900 mb-2">
                Règlement intérieur
              </h3>
              <p className="text-sm text-slate-600 mb-3">
                Toutes les règles de vie scolaire, droits et devoirs des élèves
                et des familles.
              </p>
            </div>
            <motion.a
              href={guidePdf}
              // ملي يكون عندك reglementPdf غيّر هاد السطر إلى href={reglementPdf}
              target="_blank"
              rel="noopener noreferrer"
              download="reglement-interieur-achbal-ryad.pdf"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="inline-flex items-center justify-center rounded-full border border-slate-900/30 px-4 py-2 text-xs md:text-sm font-medium text-slate-900 hover:bg-slate-900/5 transition"
            >
              Télécharger le règlement intérieur
            </motion.a>
          </motion.div>

          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5 flex flex-col justify-between"
          >
            <div>
              <h3 className="text-lg font-semibold text-slate-900 mb-2">
                Guide d&apos;inscription
              </h3>
              <p className="text-sm text-slate-600 mb-3">
                Procédure d&apos;inscription, documents à fournir et étapes à
                suivre pour une inscription réussie.
              </p>
            </div>
            <motion.a
              href={guidePdf}
              target="_blank"
              rel="noopener noreferrer"
              download="guide-inscription-achbal-ryad-final.pdf"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="inline-flex items-center justify-center rounded-full border border-slate-900/30 px-4 py-2 text-xs md:text-sm font-medium text-slate-900 hover:bg-slate-900/5 transition"
            >
              Télécharger le guide d&apos;inscription
            </motion.a>
          </motion.div>

          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5 flex flex-col justify-between"
          >
            <div>
              <h3 className="text-lg font-semibold text-slate-900 mb-2">
                Autres documents
              </h3>
              <p className="text-sm text-slate-600 mb-3">
                Listes de fournitures, fiches sanitaires, autorisations et
                autres documents administratifs.
              </p>
            </div>
            <span className="text-xs text-slate-500">
              🔜 À venir prochainement sur le site
            </span>
          </motion.div>
        </div>
      </motion.section>

      {/* SECTION 8 : Inscription 2025–2026 */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-12 md:pb-16"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.3 }}
        variants={sectionFade}
      >
        <div className="rounded-3xl bg-gradient-to-br from-sky-600 via-indigo-600 to-slate-900 text-white px-6 py-8 md:px-10 md:py-10 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div className="max-w-xl">
            <h2 className="text-2xl md:text-3xl font-bold mb-2">
              🎓 Inscription 2025 – 2026
            </h2>
            <p className="text-sm md:text-base text-slate-100 mb-3">
              Les pré-inscriptions sont ouvertes pour la prochaine rentrée
              scolaire. Places limitées, priorité aux dossiers complets.
            </p>
            <ul className="text-xs md:text-sm text-slate-100 space-y-1">
              <li>• Maternelle, Primaire, Collège et Lycée</li>
              <li>• Accompagnement personnalisé pour les nouvelles familles</li>
              <li>• Visite de l&apos;établissement sur rendez-vous</li>
            </ul>
          </div>

          <div className="flex flex-wrap gap-3">
            <motion.a
              href={`https://wa.me/212707649491?text=${encodeURIComponent(
                "Bonjour, je souhaite des informations sur l'inscription 2025-2026 au Groupe Scolaire Achbal Ryad."
              )}`}
              target="_blank"
              rel="noopener noreferrer"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="rounded-full bg-white text-slate-900 px-5 py-2.5 text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition"
            >
              Demander des informations
            </motion.a>

            <motion.a
              href="/contact"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="rounded-full border border-white/70 text-white px-5 py-2.5 text-sm md:text-base font-medium hover:bg-white/10 transition"
            >
              Prendre rendez-vous
            </motion.a>
          </div>
        </div>
      </motion.section>

      {/* SECTION 9 : Infos pratiques */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-12 md:pb-16"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.25 }}
        variants={sectionFade}
      >
        <h2 className="text-2xl md:text-3xl font-bold text-slate-900 mb-3 text-center">
          Infos pratiques en bref
        </h2>
        <p className="text-sm md:text-base text-slate-600 text-center max-w-2xl mx-auto mb-8">
          Quelques informations essentielles pour mieux préparer la scolarité de
          votre enfant au sein du Groupe Scolaire Achbal Ryad.
        </p>

        <div className="grid gap-6 md:grid-cols-3">
          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5"
          >
            <h3 className="text-lg font-semibold text-slate-900 mb-2">
              Horaires de l&apos;école
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              <span className="font-medium">Matin :</span> 08h00 – 12h00
              <br />
              <span className="font-medium">Après-midi :</span> 14h00 – 17h00
              <br />
              <span className="text-xs text-slate-500">
                (Horaires adaptables selon les cycles)
              </span>
            </p>
          </motion.div>

          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5"
          >
            <h3 className="text-lg font-semibold text-slate-900 mb-2">
              Transport scolaire
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Service de transport couvrant plusieurs quartiers aux alentours de
              Titt Mellil, avec un accompagnement sécurisé des élèves.
            </p>
          </motion.div>

          <motion.div
            variants={cardFade}
            className="rounded-3xl bg-white shadow-sm border border-slate-100 p-5"
          >
            <h3 className="text-lg font-semibold text-slate-900 mb-2">
              Coordonnées
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Adresse : GGHH+57, Titt Mellilen Casablanca
              <br />
              Téléphone : 07 07 64 94 91 / 05 22 51 07 13
              <br />
              Email : ryadachbal@gmail.com
            </p>
          </motion.div>
        </div>
      </motion.section>

      {/* SECTION 10 : CTA finale */}
      <motion.section
        className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-16 md:pb-24"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true, amount: 0.3 }}
        variants={sectionFade}
      >
        <motion.div
          variants={cardFade}
          className="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white px-6 py-8 md:px-10 md:py-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl"
        >
          <div className="max-w-xl text-center md:text-left">
            <h2 className="text-2xl md:text-3xl font-bold mb-2">
              Prêt à découvrir notre établissement ?
            </h2>

            <p className="text-sm md:text-base text-slate-200">
              Prenez rendez-vous pour une visite guidée du Groupe Scolaire Achbal
              Ryad.
            </p>

            <div className="mt-3 h-12 md:h-14 overflow-hidden">
              <AnimatePresence mode="wait">
                <motion.div
                  key={ctaHighlights[currentHighlight].title}
                  initial={{ opacity: 0, y: 10 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0, y: -10 }}
                  transition={{ duration: 0.4 }}
                  className="text-xs md:text-sm text-slate-200"
                >
                  <span className="font-semibold">
                    {ctaHighlights[currentHighlight].title} ·{" "}
                  </span>
                  <span>{ctaHighlights[currentHighlight].desc}</span>
                </motion.div>
              </AnimatePresence>
            </div>
          </div>

          <div className="flex flex-wrap justify-center md:justify-end gap-3">
            <motion.a
              href={`https://wa.me/212707649491?text=${encodeURIComponent(
                "Bonjour, je souhaite demander une visite au Groupe Scolaire Achbal Ryad."
              )}`}
              target="_blank"
              rel="noopener noreferrer"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="rounded-full bg-white text-slate-900 px-5 py-2.5 text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition"
            >
              Demander une visite
            </motion.a>

            <motion.a
              href="/contact"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.97 }}
              className="rounded-full border border-white/70 text-white px-5 py-2.5 text-sm md:text-base font-medium hover:bg-white/10 transition"
            >
              Nous contacter
            </motion.a>
          </div>
        </motion.div>
      </motion.section>
      

    </main>
  );
};

export default Index;
