import React from 'react';
import { Link } from 'react-router-dom';
import '../styles/Header.css';

const Header = () => {
  return (
    <header className="header">
      <div className="header-container">
        <Link to="/" className="logo">
          <h1>Showcase Games</h1>
        </Link>
        <nav className="nav">
          <Link to="/" className="nav-link">Каталог игр</Link>
        </nav>
      </div>
    </header>
  );
};

export default Header; 