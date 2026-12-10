import React from 'react';
import { Link } from 'react-router-dom';
import api from '../lib/api';
import useAsync from '../lib/useAsync';
import { fa } from '../lib/format';
import { ErrorBox, Empty, LoadingBlock } from '../components/States.jsx';
import '../styles/clinic.css';

export default function SpecialitiesPage() {
  const { data, error, loading, reload } = useAsync(() => api.specialities(), []);
  if (loading) return <div className="cl-wrap cl-section"><LoadingBlock rows={3} /></div>;
  if (error) return <ErrorBox error={error} onRetry={reload} />;
  const items = data?.specialities ?? [];
  return (
    <section className="cl-wrap cl-section">
      <nav className="cl-crumb"><Link to="/">صفحه اصلی</Link><span>/</span><span>تخصص‌ها</span></nav>
      <h1 className="cl-h2">تخصص‌های درمانگران</h1>
      <p className="cl-sub">با انتخاب هر تخصص، توضیحات و درمانگران مرتبط را ببینید.</p>
      {items.length === 0 ? <Empty title="هنوز تخصصی ثبت نشده است" /> : (
        <div className="cl-spec-grid">
          {items.map((s) => (
            <Link key={s.id} to={s.url || `/speciality/${s.id}`} className="cl-spec">
              {s.image && <img src={s.image} alt="" loading="lazy" style={{ width: '100%', height: 150, objectFit: 'cover', borderRadius: 12 }} />}
              <strong>{s.title}</strong>
              <span className="cl-spec__meta">{fa(s.doctors_count)} درمانگر</span>
            </Link>
          ))}
        </div>
      )}
    </section>
  );
}
