(function () {
  'use strict';

  // ---------- Mobile nav ----------
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    links.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { links.classList.remove('is-open'); });
    });
  }

  // ---------- Scroll reveal for cards ----------
  var revealTargets = document.querySelectorAll('.service-card, .testi-card');
  if ('IntersectionObserver' in window && revealTargets.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealTargets.forEach(function (el) { io.observe(el); });
  } else {
    revealTargets.forEach(function (el) { el.classList.add('in-view'); });
  }

  // ---------- Booking form ----------
  var form = document.getElementById('booking-form');
  if (!form) return;

  var statusBox = document.getElementById('form-status');
  var submitBtn = document.getElementById('booking-submit');

  function clearFieldErrors() {
    form.querySelectorAll('.field.has-error').forEach(function (f) {
      f.classList.remove('has-error');
      var msg = f.querySelector('.err-msg');
      if (msg) msg.textContent = '';
    });
  }

  function showFieldErrors(fields) {
    Object.keys(fields).forEach(function (name) {
      var input = form.querySelector('[name="' + name + '"]');
      if (!input) return;
      var wrap = input.closest('.field');
      if (!wrap) return;
      wrap.classList.add('has-error');
      var msg = wrap.querySelector('.err-msg');
      if (msg) msg.textContent = fields[name];
    });
  }

  function setStatus(type, html) {
    statusBox.className = 'form-status is-' + type;
    statusBox.innerHTML = html;
    statusBox.style.display = type === 'success' ? 'flex' : 'block';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearFieldErrors();
    statusBox.style.display = 'none';

    submitBtn.disabled = true;
    var originalLabel = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Sending your request…';

    var formData = new FormData(form);

    fetch('process-booking.php', { method: 'POST', body: formData })
      .then(function (res) { return res.json().then(function (data) { return { status: res.status, data: data }; }); })
      .then(function (result) {
        var data = result.data;
        if (data.ok) {
          form.reset();
          setStatus('success',
            '<h4>Thank you — your request is in. ✓</h4>' +
            '<p>We\'ll confirm your slot by phone or email shortly. Reference:</p>' +
            '<span class="status-ref">' + data.reference + '</span>' +
            '<a class="btn btn-gold btn-block" target="_blank" rel="noopener" href="' + data.whatsapp_url + '">' +
            waIconSvg() + ' Confirm instantly on WhatsApp</a>'
          );
        } else if (data.fields) {
          showFieldErrors(data.fields);
          setStatus('error', data.error || 'Please check the highlighted fields.');
        } else {
          var extra = data.whatsapp_url
            ? ' <a href="' + data.whatsapp_url + '" target="_blank" rel="noopener" style="text-decoration:underline;">Send via WhatsApp instead</a>.'
            : '';
          setStatus('error', (data.error || 'Something went wrong. Please try again.') + extra);
        }
      })
      .catch(function () {
        setStatus('error', 'We couldn\'t reach the server. Please call or WhatsApp us directly on +44 7904 287836.');
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalLabel;
      });
  });

  function waIconSvg() {
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' +
      '<path d="M7 17.2L4.5 19l1-3.3A7.5 7.5 0 1 1 8.7 18z"/>' +
      '<path d="M9 10.3c0 3 2.7 5.6 5.7 5.6.9 0 1-.7 1-1.2 0-.4-.2-.5-.5-.7l-1.5-.8c-.3-.1-.5-.1-.7.1l-.5.6c-1-.5-1.9-1.4-2.4-2.4l.6-.5c.2-.2.2-.4.1-.7l-.8-1.5c-.2-.3-.3-.5-.7-.5-.5 0-1.3.1-1.3 1.0z"/>' +
      '</svg>';
  }
})();
