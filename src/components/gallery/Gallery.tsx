
import React, { useState } from 'react';

// Placeholder gallery images (eventually would be populated with real images)
const placeholderImages = [
  {
    id: 1,
    src: "public/imgs/2.png",
    alt: "Infrastructure scolaire",
    category: "campus"
  },
  {
    id: 2,
    src: "public/imgs/2.png",
    alt: "Activité pédagogique",
    category: "activities"
  },
  {
    id: 3,
    src: "public/imgs/2.png",
    alt: "Salle informatique",
    category: "campus"
  },
  {
    id: 4,
    src: "public/imgs/2.png",
    alt: "Cours de programmation",
    category: "activities"
  },
  {
    id: 5,
    src: "public/imgs/2.png",
    alt: "Sortie scolaire",
    category: "events"
  },
  {
    id: 6,
    src: "public/imgs/2.png",
    alt: "Vue aérienne du campus",
    category: "campus"
  }
];

const Gallery = () => {
  const [filter, setFilter] = useState('all');
  const [selectedImage, setSelectedImage] = useState<number | null>(null);

  const filteredImages = filter === 'all' 
    ? placeholderImages 
    : placeholderImages.filter(image => image.category === filter);

  const openModal = (id: number) => {
    setSelectedImage(id);
    document.body.style.overflow = 'hidden';
  };

  const closeModal = () => {
    setSelectedImage(null);
    document.body.style.overflow = 'auto';
  };
  
  return (
    <div>
      <div className="flex justify-center mb-8">
        <div className="inline-flex flex-wrap justify-center gap-2">
          <button 
            className={`px-4 py-2 rounded-md ${filter === 'all' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}`}
            onClick={() => setFilter('all')}
          >
            Tout
          </button>
          <button 
            className={`px-4 py-2 rounded-md ${filter === 'campus' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}`}
            onClick={() => setFilter('campus')}
          >
            Campus
          </button>
          <button 
            className={`px-4 py-2 rounded-md ${filter === 'activities' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}`}
            onClick={() => setFilter('activities')}
          >
            Activités
          </button>
          <button 
            className={`px-4 py-2 rounded-md ${filter === 'events' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}`}
            onClick={() => setFilter('events')}
          >
            Événements
          </button>
        </div>
      </div>
      
      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
        {filteredImages.map((image) => (
          <div 
            key={image.id} 
            className="relative overflow-hidden rounded-lg cursor-pointer group h-64"
            onClick={() => openModal(image.id)}
          >
            <img 
              src={image.src} 
              alt={image.alt} 
              className="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110" 
            />
            <div className="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
              <p className="text-white text-lg font-medium">{image.alt}</p>
            </div>
          </div>
        ))}
      </div>

      {/* Image Modal */}
      {selectedImage !== null && (
        <div className="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" onClick={closeModal}>
          <div className="relative max-w-4xl w-full" onClick={e => e.stopPropagation()}>
            <button 
              className="absolute -top-10 right-0 text-white text-2xl"
              onClick={closeModal}
            >
              &times;
            </button>
            <img 
              src={placeholderImages.find(img => img.id === selectedImage)?.src} 
              alt={placeholderImages.find(img => img.id === selectedImage)?.alt} 
              className="w-full h-auto max-h-[80vh] object-contain"
            />
          </div>
        </div>
      )}
    </div>
  );
};

export default Gallery;
