import React, { useState, useEffect } from 'react';
import { useParams, Link } from 'react-router-dom';
import '../styles/GameDetail.css';

const GameDetail = () => {
  const { slug } = useParams();
  const [game, setGame] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    fetchGame();
  }, [slug]);

  const fetchGame = async () => {
    try {
      const response = await fetch(`http://localhost:8000/game/${slug}`, {
        headers: {
          'Authorization': 'Basic demo-token-123'
        }
      });
      
      if (!response.ok) {
        if (response.status === 404) {
          throw new Error('Игра не найдена');
        }
        throw new Error('Ошибка загрузки игры');
      }
      
      const data = await response.json();
      setGame(data);
      setLoading(false);
    } catch (err) {
      setError(err.message);
      setLoading(false);
    }
  };

  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('ru-RU', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };

  if (loading) {
    return (
      <div className="loading">
        <div className="loading-spinner"></div>
        <p>Загрузка информации об игре...</p>
      </div>
    );
  }

  if (error) {
    return (
      <div className="error">
        <h2>Ошибка</h2>
        <p>{error}</p>
        <Link to="/" className="back-button">
          Вернуться к каталогу
        </Link>
      </div>
    );
  }

  if (!game) {
    return (
      <div className="error">
        <h2>Игра не найдена</h2>
        <Link to="/" className="back-button">
          Вернуться к каталогу
        </Link>
      </div>
    );
  }

  return (
    <div className="game-detail">
      <div className="game-detail-container">
        <Link to="/" className="back-link">
          ← Вернуться к каталогу
        </Link>
        
        <div className="game-detail-content">
          <div className="game-detail-image">
            <img 
              src={game.poster} 
              alt={game.name}
              onError={(e) => {
                e.target.src = '/images/placeholder.jpg';
              }}
            />
          </div>
          
          <div className="game-detail-info">
            <h1 className="game-detail-title">{game.name}</h1>
            
            <div className="game-detail-meta">
              <div className="game-rating">
                <span className="rating-label">Рейтинг:</span>
                <span className="rating-value">{game.rating.toFixed(1)}</span>
              </div>
              
              {game.released && (
                <div className="game-release-date">
                  <span className="release-label">Дата релиза:</span>
                  <span className="release-date">{formatDate(game.released)}</span>
                </div>
              )}
            </div>
            
            {game.description && (
              <div className="game-description">
                <h3>Описание</h3>
                <p>{game.description}</p>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default GameDetail; 