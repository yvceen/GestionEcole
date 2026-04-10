import React from 'react';
import { School, Calendar, Activity, Info } from 'lucide-react';

const features = [
  {
    icon: School,
    title: 'Éducation de qualité',
    description: 'Notre programme éducatif est conçu pour stimuler la curiosité intellectuelle et favoriser l\'excellence académique.'
  },
  {
    icon: Calendar,
    title: 'Environnement stimulant',
    description: 'Nos installations modernes et notre personnel dévoué créent un cadre idéal pour l\'épanouissement des élèves.'
  },
  {
    icon: Activity,
    title: 'Activités diversifiées',
    description: 'Nous proposons une gamme variée d\'activités parascolaires pour développer les talents et passions de chaque élève.'
  },
  {
    icon: Info,
    title: 'Valeurs fondamentales',
    description: 'Nous transmettons des valeurs essentielles comme le respect, la responsabilité et l\'engagement communautaire.'
  }
];

const Features = () => {
  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="max-w-3xl mx-auto text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold font-serif text-gray-800 mb-4">
            Notre Approche Éducative
          </h2>
          <p className="text-gray-600">
            Au Groupe Scolaire Achbal Ryad, nous croyons en une éducation complète qui prépare nos élèves à devenir des citoyens responsables et accomplis.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {features.map((feature, index) => (
            <div 
              key={index} 
              className="bg-white p-6 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transform transition-all duration-300 ease-in-out hover:-translate-y-2 hover:bg-blue-900/20"
            >
              <div className="h-12 w-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 text-primary transition-all duration-300 ease-in-out transform hover:scale-110">
                <feature.icon className="h-6 w-6" />
              </div>
              <h3 className="text-xl font-bold mb-2">{feature.title}</h3>
              <p className="text-gray-600">{feature.description}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Features;
