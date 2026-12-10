import React from 'react';
import ErrorPage from '../components/ErrorPage.jsx';

export default function NotFound() {
  return <ErrorPage status={404} />;
}
