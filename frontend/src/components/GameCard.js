import React from 'react';
import { Link } from 'react-router-dom';
import '../styles/GameCard.css';

const GameCard = ({ game }) => {
  const { id, slug, name, poster, rating } = game;

  return (
    <Link to={`/game/${slug}`} className="game-card">
      <div className="game-card-image">
        <img 
          src={poster} 
          alt={name}
          onError={(e) => {
            e.target.src = '/images/placeholder.jpg';
          }}
        />
        <div className="game-card-rating">
          <span className="rating-value">{rating.toFixed(1)}</span>
        </div>
      </div>
      <div className="game-card-content">
        <h3 className="game-card-title">{name}</h3>
        <div className="game-card-rating-display">
          <span className="rating-label">Рейтинг:</span>
          <span className="rating-number">{rating.toFixed(1)}</span>
        </div>
      </div>
    </Link>
  );
};

export default GameCard; 