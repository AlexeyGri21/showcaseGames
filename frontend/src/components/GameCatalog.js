import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import GameCard from './GameCard';
import '../styles/GameCatalog.css';

const GameCatalog = () => {
  const [games, setGames] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [sortOrder, setSortOrder] = useState('desc');

  useEffect(() => {
    fetchGames();
  }, []);

  const fetchGames = async () => {
    try {
      const response = await fetch('http://localhost:8000/games', {
        headers: {
          'Authorization': 'Basic demo-token-123'
        }
      });
      
      if (!response.ok) {
        throw new Error('Failed to fetch games');
      }
      
      const data = await response.json();
      setGames(data);
      setLoading(false);
    } catch (err) {
      setError(err.message);
      setLoading(false);
    }
  };

  const handleSortChange = (e) => {
    setSortOrder(e.target.value);
  };

  const sortedGames = [...games].sort((a, b) => {
    if (sortOrder === 'desc') {
      return b.rating - a.rating;
    } else {
      return a.rating - b.rating;
    }
  });

  if (loading) {
    return (
      <div className="loading">
        <div className="loading-spinner"></div>
        <p>Загрузка игр...</p>
      </div>
    );
  }

  if (error) {
    return (
      <div className="error">
        <h2>Ошибка загрузки</h2>
        <p>{error}</p>
        <button onClick={fetchGames} className="retry-button">
          Попробовать снова
        </button>
      </div>
    );
  }

  return (
    <div className="game-catalog">
      <div className="catalog-header">
        <h2>Каталог игр</h2>
        <div className="sort-controls">
          <label htmlFor="sort-select">Сортировка по рейтингу:</label>
          <select 
            id="sort-select" 
            value={sortOrder} 
            onChange={handleSortChange}
            className="sort-select"
          >
            <option value="desc">По убыванию</option>
            <option value="asc">По возрастанию</option>
          </select>
        </div>
      </div>
      
      <div className="games-grid">
        {sortedGames.map((game) => (
          <GameCard key={game.id} game={game} />
        ))}
      </div>
    </div>
  );
};

export default GameCatalog; 