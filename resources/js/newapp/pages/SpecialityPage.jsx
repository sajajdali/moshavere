import React, { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import api from '../lib/api';
import useAsync from '../lib/useAsync';
import { useSite } from '../lib/SiteContext.jsx';
import { fa } from '../lib/format';
import { ErrorBox, Empty, LoadingBlock } from '../components/States.jsx';
import DoctorTile from '../components/ClinicDoctorTile.jsx';
import BookingSheet from '../components/BookingSheet.jsx';
import NotFound from './NotFound.jsx';
import '../styles/clinic.css';

export default function SpecialityPage() {
  const { id } = useParams();
  const { data, error, loading, reload } = useAsync(() => api.speciality(id), [id]);
  const [booking, setBooking] = useState(null);
  const speciality = data?.speciality;
  const { site } = useSite();

  useEffect(() => { setBooking(null); }, [id]);
  useEffect(() => {
    const clear = () => {
      document.querySelectorAll('[data-speciality-seo]').forEach((node) => node.remove());
      document.title = site?.title || 'نوبت دهی';
    };
    const seo = speciality?.seo;
    if (!seo) return clear;
    clear();
    document.title = seo.title;
    const append = (tag, attributes, content) => {
      const node = document.createElement(tag);
      node.setAttribute('data-speciality-seo', '');
      Object.entries(attributes).forEach(([key, value]) => node.setAttribute(key, value));
      if (content) node.textContent = content;
      document.head.appendChild(node);
    };
    const meta = (key, value, property = false) => {
      if (value) append('meta', { [property ? 'property' : 'name']: key, content: value });
    };
    meta('description', seo.description);
    meta('robots', seo.robots);
    append('link', { rel: 'canonical', href: seo.canonical });
    meta('og:type', 'website', true);
    meta('og:locale', 'fa_IR', true);
    meta('og:title', seo.og_title, true);
    meta('og:description', seo.og_description, true);
    meta('og:url', seo.url, true);
    meta('og:image', seo.image, true);
    if (seo.image) meta('og:image:alt', seo.image_alt, true);
    meta('twitter:card', seo.image ? 'summary_large_image' : 'summary');
    meta('twitter:title', seo.og_title);
    meta('twitter:description', seo.og_description);
    meta('twitter:image', seo.image);
    if (seo.image) meta('twitter:image:alt', seo.image_alt);
    append('script', { type: 'application/ld+json' }, JSON.stringify(seo.structured_data));
    return clear;
  }, [speciality, site?.title]);

  if (loading) return <div className="cl-wrap cl-section"><LoadingBlock rows={3} height={150} /></div>;
  if (error?.status === 404) return <NotFound />;
  if (error) return <ErrorBox error={error} onRetry={reload} />;
  if (!speciality) return <NotFound />;
  const doctors = data.doctors ?? [];

  return (
    <>
      <section className="cl-booking">
        <div className="cl-wrap cl-booking__in">
          <nav className="cl-crumb" aria-label="مسیر صفحه">
            <Link to="/">صفحه اصلی</Link><span>/</span><Link to="/specialities">تخصص‌ها</Link><span>/</span><span>{speciality.title}</span>
          </nav>
          <h1 className="cl-h2">{speciality.title}</h1>
          <p className="cl-sub">معرفی تخصص و درمانگران مرتبط · {fa(doctors.length)} درمانگر</p>
        </div>
      </section>
      {(speciality.image || speciality.description_html) && (
        <section className="cl-wrap cl-section">
          <article className="cl-dep cl-about">
            {speciality.image && <img src={speciality.image} alt={speciality.seo?.image_alt || speciality.title} className="cl-about__banner" />}
            {speciality.description_html && <div className="cl-richtext" dangerouslySetInnerHTML={{ __html: speciality.description_html }} />}
          </article>
        </section>
      )}
      <section className="cl-wrap cl-section">
        <h2 className="cl-h2">درمانگران {speciality.title}</h2>
        {doctors.length === 0
          ? <Empty title="در حال حاضر درمانگری برای این تخصص در دسترس نیست" hint="می‌توانید تخصص‌های دیگر را مشاهده کنید." />
          : <div className="cl-grid">{doctors.map((d) => <DoctorTile key={d.id} d={d} onBook={setBooking} />)}</div>}
      </section>
      {speciality.gallery?.length > 0 && (
        <section className="cl-wrap cl-section">
          <h2 className="cl-h2">تصاویر {speciality.title}</h2>
          <div className="cl-grid">
            {speciality.gallery.map((src, index) => (
              <a key={src} href={src} target="_blank" rel="noopener noreferrer">
                <img src={src} alt={`${speciality.title}، تصویر ${fa(index + 1)}`} loading="lazy" style={{ width: '100%', height: 240, objectFit: 'cover', borderRadius: 16 }} />
              </a>
            ))}
          </div>
        </section>
      )}
      {booking && <BookingSheet doctorId={booking.doctorId} onClose={() => setBooking(null)} />}
    </>
  );
}
