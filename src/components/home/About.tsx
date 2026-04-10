
import React from 'react';
import { Link } from 'react-router-dom';

const About = () => {
  return (
    <section className="py-16">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          <div>
            <h2 className="section-title mb-6">Notre Établissement</h2>
            <p className="text-gray-700 mb-4">
            Notre mission est de fournir une éducation de qualité qui nourrit l'esprit, développe le caractère et prépare les élèves à devenir des citoyens responsables et accomplis.

Avec des installations modernes, un personnel enseignant hautement qualifié et un programme académique rigoureux, nous créons un environnement où chaque élève peut exceller et développer son plein potentiel.
            </p>
            <p className="text-gray-700 mb-6">
              Avec des installations modernes, un personnel enseignant hautement qualifié et un programme académique rigoureux, nous créons un environnement où chaque élève peut exceller 
              et développer son plein potentiel.
            </p>
            <Link to="/etablissement" className="btn-primary">
              En savoir plus
            </Link>
          </div>
          <div className="rounded-lg overflow-hidden shadow-xl">
          <img 
  src="imgs/1.png" 
  alt="Campus du Groupe Scolaire Achbal Ryad" 
  className="w-full h-full object-cover"
/>
          </div>
        </div>
      </div>
    </section>
  );
};

export default About;
