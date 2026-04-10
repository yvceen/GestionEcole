
import React from 'react';
import { Link } from 'react-router-dom';
import { Calendar } from 'lucide-react';

const events = [
  {
    id: 1,
title: "Journée Portes Ouvertes – Groupe Scolaire Achbal Ryad",
description: "Venez découvrir notre établissement et rencontrer l'équipe pédagogique. Cette journée permettra aux parents et aux futurs élèves de découvrir l'école, ses installations, et les projets éducatifs, y compris la robotique, les activités artistiques et sportives, ainsi que les valeurs et la vision de notre établissement.",
date: "bientôt",
image: "imgs/inscription.jpg"  // Remplace par le nom exact de ton fichier image

  },
  {
    id: 2,
    title: "Spectacle de fin d'année",
    description: " Célébration des efforts des élèves tout au long de l'année avec de la musique, des danses et des performances. Les élèves et leurs familles sont invités à participer à cette fête spéciale.",
    date: "bientôt",
    image: "imgs/SPECTACLE DE FIN.png"  // Remplace par le nom exact de ton fichier image
  },
  {
    id: 3,
    title: "Compétition de Robotique Inter-écoles",
    description: "Description : Organisez une compétition entre différentes écoles où les élèves présentent leurs projets robotiques, comme des robots suiveurs de ligne ou des robots éviteurs d'obstacles. Les équipes peuvent être constituées d'élèves de différents niveaux et peuvent être jugées sur des critères comme la créativité, la fonctionnalité et l'ingéniosité.",
    date: "bientôt",
    image: "imgs/robotique.jpg"  // Remplace par le nom exact de ton fichier image
  }
];

const LatestEvents = () => {
  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="flex justify-between items-center mb-12">
          <h2 className="section-title">Événements à Venir</h2>
          
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {events.map((event) => (
            <div key={event.id} className="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
              <img 
                src={event.image} 
                alt={event.title} 
                className="w-full h-48 object-cover"
              />
              <div className="p-6">
                <div className="flex items-center text-gray-500 mb-2">
                  <Calendar className="h-4 w-4 mr-2" />
                  <span className="text-sm">{event.date}</span>
                </div>
                <h3 className="text-xl font-bold mb-2">{event.title}</h3>
                <p className="text-gray-600 mb-4">{event.description}</p>
                
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default LatestEvents;
