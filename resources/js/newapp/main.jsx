import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App.jsx';
import AppErrorBoundary from './components/AppErrorBoundary.jsx';
import './styles/theme.css';

const el = document.getElementById('newapp-root');

if (el) {
  let bootstrap = null;
  try {
    bootstrap = JSON.parse(el.dataset.bootstrap || 'null');
  } catch {
    bootstrap = null;
  }
  createRoot(el).render(
    <AppErrorBoundary brand={{ ...bootstrap?.site, logo: bootstrap?.images?.clinic_logo || bootstrap?.site?.logo }}>
      <App bootstrap={bootstrap} />
    </AppErrorBoundary>,
  );
}
