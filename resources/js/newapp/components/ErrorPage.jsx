import React, { useEffect, useState } from 'react';
import { useSite } from '../lib/SiteContext.jsx';
import '../../../css/error-pages.css';

export default function ErrorPage({ status = 404, onRetry, brand, standalone = false }) {
  const { site, images } = useSite();
  const serverError = status === 500;
  const name = brand?.title || site?.title || 'مجموعه';
  const [failedLogos, setFailedLogos] = useState([]);
  const logo = [brand?.logo, images?.clinic_logo, site?.logo, '/images/error-brand-logo.webp']
    .find((src) => src && !failedLogos.includes(src));

  useEffect(() => {
    const previousTitle = document.title;
    document.title = `${serverError ? 'خطای موقت سرور' : 'صفحه پیدا نشد'} | ${name}`;
    const robots = document.createElement('meta');
    robots.name = 'robots';
    robots.content = 'noindex, follow';
    document.head.appendChild(robots);
    return () => { document.title = previousTitle; robots.remove(); };
  }, [name, serverError]);

  return (
    <section className={`brand-error${standalone ? ' brand-error--standalone' : ''}`} aria-label={serverError ? 'خطای سرور' : 'صفحه پیدا نشد'}>
      <div className="brand-error__card">
        <a href="/" className="brand-error__brand" aria-label={`صفحه اصلی ${name}`}>
          {logo && <img src={logo} alt={`لوگوی ${name}`} className="brand-error__logo" onError={() => setFailedLogos((previous) => [...previous, logo])} />}
          <span>{name}</span>
        </a>
        <div className="brand-error__art" aria-hidden="true">
          <span className="brand-error__orbit" />
          <span className="brand-error__code">{serverError ? '۵۰۰' : '۴۰۴'}</span>
          <span className="brand-error__badge">{serverError ? 'کمی مکث، دوباره تلاش' : 'یک مسیر تازه پیدا کنیم'}</span>
        </div>
        <p className="brand-error__eyebrow">{serverError ? 'یک وقفه کوتاه در مسیر' : 'این مسیر به مقصد نرسید'}</p>
        <h1>{serverError ? 'در حال حاضر مشکلی پیش آمده' : 'صفحه‌ای که دنبالش هستید پیدا نشد'}</h1>
        <p className="brand-error__description">
          {serverError ? 'در دریافت اطلاعات مشکلی پیش آمده است. لطفاً کمی بعد دوباره تلاش کنید.'
            : 'ممکن است آدرس تغییر کرده باشد یا این صفحه دیگر در دسترس نباشد. از صفحه اصلی مسیرتان را ادامه دهید.'}
        </p>
        <div className="brand-error__actions">
          <a href="/" className="brand-error__primary">بازگشت به صفحه اصلی <span aria-hidden="true">←</span></a>
          {serverError && <button type="button" className="brand-error__secondary" onClick={onRetry || (() => window.location.reload())}>تلاش دوباره</button>}
        </div>
        <p className="brand-error__footnote">{name} <span aria-hidden="true">·</span> همراه شما در ادامه مسیر</p>
      </div>
    </section>
  );
}
