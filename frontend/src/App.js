import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Header from './components/Header';
import GameCatalog from './components/GameCatalog';
import GameDetail from './components/GameDetail';
import './styles/App.css';

function App() {
  return (
    <Router>
      <div className="app">
        <Header />
        <main className="main-content">
          <Routes>
            <Route path="/" element={<GameCatalog />} />
            <Route path="/game/:slug" element={<GameDetail />} />
          </Routes>
        </main>
      </div>
    </Router>
  );
}

export default App; 