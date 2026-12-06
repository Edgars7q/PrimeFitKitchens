'use strict';

const settings = window.PRIME_FIT_SETTINGS || {};
const form = document.querySelector('.enquiry-form');
const status = document.querySelector('.form-status');
const submitButton = form.querySelector('button[type="submit"]');
const dialog = document.querySelector('.photo-dialog');
const dialogPhoto = dialog.querySelector('.photo-full');
const dialogTitle = dialog.querySelector('#photo-title');
let galleryTrigger = null;

// Each link still opens its photograph when JavaScript is unavailable.
document.querySelectorAll('[data-gallery]').forEach(link => {
  const galleryUrl = settings.galleryUrls?.[link.dataset.gallery];
  if (galleryUrl) {
    link.href = galleryUrl;
    return;
  }

  if (typeof dialog.showModal !== 'function') return;

  link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
    event.preventDefault();
    galleryTrigger = link;
    dialogTitle.textContent = link.closest('.gallery').querySelector('h2').textContent;
    dialogPhoto.src = link.href;
    dialogPhoto.alt = link.querySelector('img').alt;
    dialog.showModal();
  });
});

dialog.addEventListener('close', () => {
  galleryTrigger?.focus({ preventScroll: true });
});

dialog.addEventListener('click', event => {
  if (event.target !== dialog) return;
  const bounds = dialog.getBoundingClientRect();
  const outsideDialog = event.clientX < bounds.left || event.clientX > bounds.right ||
    event.clientY < bounds.top || event.clientY > bounds.bottom;
  if (outsideDialog) dialog.close();
});

if (settings.contactEmail) {
  const alternative = document.querySelector('.contact-alternative');
  const emailLink = document.createElement('a');
  emailLink.href = `mailto:${settings.contactEmail}`;
  emailLink.textContent = settings.contactEmail;
  alternative.append('Or email ', emailLink, '.');
  alternative.hidden = false;
}

form.addEventListener('input', event => {
  event.target.removeAttribute('aria-invalid');
});

form.addEventListener('submit', async event => {
  event.preventDefault();
  if (submitButton.disabled) return;

  status.removeAttribute('data-state');
  status.textContent = '';

  if (window.location.protocol === 'file:') {
    status.dataset.state = 'error';
    status.textContent = 'Please use the hosted website to send your enquiry.';
    status.focus({ preventScroll: true });
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = 'Sending…';
  form.setAttribute('aria-busy', 'true');
  const controller = new AbortController();
  const timeout = window.setTimeout(() => controller.abort(), 20000);

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      headers: { Accept: 'application/json' },
      body: new FormData(form),
      signal: controller.signal,
      credentials: 'same-origin'
    });

    if (!response.headers.get('content-type')?.includes('application/json')) {
      throw new Error('The enquiry service is unavailable. Please contact us through Instagram.');
    }

    const result = await response.json();
    if (!response.ok || result.ok !== true) {
      if (result.field) {
        const field = form.elements.namedItem(result.field);
        field?.setAttribute('aria-invalid', 'true');
      }
      throw new Error(result.message || 'Your enquiry could not be sent. Please try again.');
    }

    form.reset();
    status.textContent = result.message;
    status.dataset.state = 'success';
  } catch (error) {
    status.dataset.state = 'error';
    status.textContent = error.name === 'AbortError'
      ? 'The response timed out. Your enquiry may have reached us. Please contact us through Instagram before sending it again.'
      : error.message;
  } finally {
    window.clearTimeout(timeout);
    submitButton.disabled = false;
    submitButton.textContent = 'Send enquiry';
    form.removeAttribute('aria-busy');
    status.focus({ preventScroll: true });
  }
});
