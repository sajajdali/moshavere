import React from 'react';
import ErrorPage from './ErrorPage.jsx';

export default class AppErrorBoundary extends React.Component {
  state = { failed: false };

  static getDerivedStateFromError() {
    return { failed: true };
  }

  render() {
    return this.state.failed
      ? <ErrorPage status={500} standalone brand={this.props.brand} />
      : this.props.children;
  }
}
