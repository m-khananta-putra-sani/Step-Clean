(() => {
  const rm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Premium Loading Screen
  const loader = document.getElementById('sc-loader');
  if (loader) {
    const bar = document.getElementById('sc-loader-bar');
    const pct = document.getElementById('sc-loader-pct');
    const skip = document.documentElement.classList.contains('sc-skip-loader') || rm;

    if (skip) {
      loader.remove();
      document.body.classList.add('sc-entered');
    } else {
      const start = performance.now();
      const minDuration = 850;
      let pageReady = document.readyState === 'complete';
      let finished = false;

      if (!pageReady) {
        window.addEventListener('load', () => {
          pageReady = true;
        }, { once: true });
      }

      const stepLoader = (now) => {
        if (finished) return;
        const elapsed = now - start;
        const timeRatio = Math.min(elapsed / minDuration, 1);
        const eased = 1 - Math.pow(1 - timeRatio, 3);
        const targetPct = pageReady && timeRatio >= 1 ? 100 : Math.min(94, Math.round(eased * 94));

        if (bar) bar.style.width = targetPct + '%';
        if (pct) pct.textContent = targetPct + '%';

        if ((pageReady && timeRatio >= 1) || elapsed >= 1700) {
          finished = true;
          if (bar) bar.style.width = '100%';
          if (pct) pct.textContent = '100%';
          try {
            sessionStorage.setItem('sc_loaded', '1');
          } catch (e) {}
          setTimeout(() => {
            loader.classList.add('is-done');
            document.body.classList.add('sc-entered');
            setTimeout(() => loader.remove(), 560);
          }, 140);
          return;
        }
        requestAnimationFrame(stepLoader);
      };

      requestAnimationFrame(stepLoader);
    }
  }

  // 2. Navbar scroll transition
  const nav = document.getElementById('nav');
  if (nav) {
    const onScroll = () => nav.classList.toggle('sc', scrollY > 20);
    onScroll();
    addEventListener('scroll', onScroll, { passive: true });
  }

  // 3. Scroll reveal
  const rvEls = document.querySelectorAll('.rv');
  if (rvEls.length) {
    if (rm || !('IntersectionObserver' in window)) {
      rvEls.forEach((el) => el.classList.add('in'));
    } else {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('in');
              io.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.1 }
      );
      rvEls.forEach((el) => io.observe(el));
    }
  }

  // 4. Animated counters (real DB stats)
  document.querySelectorAll('[data-count]').forEach((el) => {
    const to = Number(el.dataset.count) || 0;
    if (rm || !to) {
      el.textContent = String(to);
      return;
    }
    let t0 = null;
    const step = (t) => {
      t0 ??= t;
      const p = Math.min((t - t0) / 900, 1);
      el.textContent = String(Math.round(to * (1 - Math.pow(1 - p, 3))));
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

  // 5. Toast close & auto-dismiss
  document.querySelectorAll('.toast-sc').forEach((toast) => {
    const close = toast.querySelector('.toast-close');
    const hide = () => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(-8px)';
      toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
      setTimeout(() => toast.remove(), 260);
    };
    if (close) close.addEventListener('click', hide);
    setTimeout(hide, 4500);
  });

  // 6. Copy order code button
  document.querySelectorAll('[data-copy]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const text = btn.dataset.copy || '';
      try {
        await navigator.clipboard.writeText(text);
        const orig = btn.textContent;
        btn.textContent = 'Kode Tersalin';
        setTimeout(() => {
          btn.textContent = orig;
        }, 2000);
      } catch (e) {}
    });
  });

  // 7. Confirmation Modal (Admin) with native fallback
  const modalEl = document.getElementById('scConfirmModal');
  const modalMsg = document.getElementById('scConfirmMsg');
  const modalOk = document.getElementById('scConfirmOk');
  let pendingAction = null;

  if (modalEl && window.bootstrap && bootstrap.Modal) {
    const modal = new bootstrap.Modal(modalEl);

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!(form instanceof HTMLFormElement)) return;
      const msg = form.dataset.confirm;
      if (!msg || form.dataset.confirmed === '1') return;
      e.preventDefault();
      modalMsg.textContent = msg;
      pendingAction = () => {
        form.dataset.confirmed = '1';
        form.submit();
      };
      modal.show();
    });

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('button[data-confirm]');
      if (!btn) return;
      const form = btn.form;
      if (!form || btn.dataset.confirmed === '1') return;
      e.preventDefault();
      modalMsg.textContent = btn.dataset.confirm;
      pendingAction = () => {
        btn.dataset.confirmed = '1';
        if (btn.name) {
          const hidden = document.createElement('input');
          hidden.type = 'hidden';
          hidden.name = btn.name;
          hidden.value = btn.value;
          form.appendChild(hidden);
        }
        form.dataset.confirmed = '1';
        form.submit();
      };
      modal.show();
    });

    modalOk.addEventListener('click', () => {
      modal.hide();
      if (pendingAction) {
        const fn = pendingAction;
        pendingAction = null;
        fn();
      }
    });
  } else {
    document.addEventListener('submit', (e) => {
      const m = e.target.dataset?.confirm;
      if (m && !confirm(m)) e.preventDefault();
    });
    document.addEventListener('click', (e) => {
      const b = e.target.closest('button[data-confirm]');
      if (b && !confirm(b.dataset.confirm)) e.preventDefault();
    });
  }

  // 8. Booking Wizard
  const w = document.getElementById('wiz');
  if (!w) return;

  const steps = [...w.querySelectorAll('.wz')];
  const stepBtns = [...document.querySelectorAll('#wiz-steps .wiz-step')];
  const bar = document.getElementById('bar');
  const prev = document.getElementById('prev');
  const next = document.getElementById('next');
  const send = document.getElementById('send');
  const alertBox = document.getElementById('wiz-alert');
  const liveTotal = document.getElementById('live-total');
  const pickupSchedule = document.getElementById('pickup-schedule');
  const addressWrap = document.getElementById('address-wrap');
  const photoInput = document.getElementById('bk-photo');
  const photoPreview = document.getElementById('bk-photo-preview');
  const photoImg = document.getElementById('bk-photo-img');

  const pickupFee = Number(w.dataset.pickupFee || 10000);
  const deliveryFee = Number(w.dataset.deliveryFee || 10000);
  let i = 0;

  const showError = (msg) => {
    if (!alertBox) return;
    if (!msg) {
      alertBox.classList.add('d-none');
      alertBox.textContent = '';
      return;
    }
    alertBox.textContent = msg;
    alertBox.classList.remove('d-none');
    alertBox.scrollIntoView({ behavior: rm ? 'auto' : 'smooth', block: 'nearest' });
  };

  const getSelectedService = () => w.querySelector('[name="service_id"]:checked');

  const calcTotal = () => {
    const s = getSelectedService();
    const q = Math.max(1, Math.min(20, Number(w.qty.value) || 1));
    const pk = w.pickup_method.value === 'Dijemput';
    const dl = w.delivery_method.value === 'Diantar';
    const svcPrice = s ? Number(s.dataset.price || 0) : 0;
    return svcPrice * q + (pk ? pickupFee : 0) + (dl ? deliveryFee : 0);
  };

  const updateLogisticsUI = () => {
    const pk = w.pickup_method.value === 'Dijemput';
    const dl = w.delivery_method.value === 'Diantar';
    if (pickupSchedule) {
      pickupSchedule.classList.toggle('d-none', !pk);
    }
    if (addressWrap) {
      addressWrap.classList.toggle('opacity-75', !pk && !dl);
    }
    if (liveTotal) {
      liveTotal.textContent = 'Rp ' + calcTotal().toLocaleString('id-ID');
    }
  };

  if (photoInput && photoPreview && photoImg) {
    photoInput.addEventListener('change', () => {
      showError('');
      const file = photoInput.files?.[0];
      if (!file) {
        photoPreview.classList.add('d-none');
        return;
      }
      if (file.size > 3 * 1024 * 1024) {
        showError('Ukuran foto maksimal 3 MB.');
        photoInput.value = '';
        photoPreview.classList.add('d-none');
        return;
      }
      const reader = new FileReader();
      reader.onload = () => {
        photoImg.src = String(reader.result || '');
        photoPreview.classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    });
  }

  const validateStep = (idx) => {
    showError('');
    if (idx === 0 && !getSelectedService()) {
      showError('Pilih salah satu paket layanan terlebih dahulu.');
      return false;
    }
    if (idx === 1) {
      const name = w.name.value.trim();
      const wa = w.whatsapp.value.replace(/[\s-]/g, '');
      const shoe = w.shoe_type.value.trim();
      const qty = Number(w.qty.value);
      if (name.length < 3) {
        showError('Nama lengkap minimal 3 karakter.');
        return false;
      }
      if (!/^(\+62|62|0)8\d{7,12}$/.test(wa)) {
        showError('Format nomor WhatsApp tidak valid (contoh: 081234567890).');
        return false;
      }
      if (shoe.length < 2) {
        showError('Jenis atau merek sepatu wajib diisi.');
        return false;
      }
      if (!Number.isInteger(qty) || qty < 1 || qty > 20) {
        showError('Jumlah sepatu harus antara 1 sampai 20 pasang.');
        return false;
      }
    }
    if (idx === 2) {
      const pk = w.pickup_method.value === 'Dijemput';
      const dl = w.delivery_method.value === 'Diantar';
      if ((pk || dl) && w.address.value.trim().length < 8) {
        showError('Alamat lengkap wajib diisi untuk layanan jemput atau antar.');
        return false;
      }
      if (pk && !w.pickup_date.value) {
        showError('Pilih tanggal penjemputan terlebih dahulu.');
        return false;
      }
    }
    return true;
  };

  const renderReview = () => {
    const rev = document.getElementById('review');
    const s = getSelectedService();
    if (!rev || !s) return;
    rev.textContent = '';

    const q = Math.max(1, Math.min(20, Number(w.qty.value) || 1));
    const total = calcTotal();
    const svcName = s.closest('label')?.querySelector('.fw-bold')?.textContent || 'Layanan';

    const rows = [
      ['Layanan', `${svcName} (${q} pasang)`],
      ['Pelanggan', `${w.name.value.trim()} (${w.whatsapp.value.trim()})`],
      ['Sepatu', w.shoe_type.value.trim()],
      ['Penjemputan', w.pickup_method.value + (w.pickup_method.value === 'Dijemput' && w.pickup_date.value ? ` · ${w.pickup_date.value}` : '')],
      ['Pengembalian', w.delivery_method.value],
      ['Estimasi Pengerjaan', `±${s.dataset.days} hari kerja`],
    ];

    rows.forEach(([label, value]) => {
      const row = document.createElement('div');
      row.className = 'fee-row';
      const k = document.createElement('span');
      k.textContent = label;
      const v = document.createElement('strong');
      v.textContent = value;
      row.append(k, v);
      rev.appendChild(row);
    });

    const totalRow = document.createElement('div');
    totalRow.className = 'd-flex justify-content-between align-items-center pt-3 mt-2';
    const tl = document.createElement('span');
    tl.className = 'fw-semibold';
    tl.textContent = 'Perkiraan Total';
    const tv = document.createElement('strong');
    tv.className = 'fs-4 text-blue';
    tv.textContent = 'Rp ' + total.toLocaleString('id-ID');
    totalRow.append(tl, tv);
    rev.appendChild(totalRow);
  };

  const showStep = () => {
    steps.forEach((s, k) => s.classList.toggle('active', k === i));
    stepBtns.forEach((b, k) => {
      b.classList.toggle('active', k === i);
      b.classList.toggle('done', k < i);
    });
    const pctVal = (i + 1) * 25;
    bar.style.width = pctVal + '%';
    bar.setAttribute('aria-valuenow', String(pctVal));
    prev.style.visibility = i ? 'visible' : 'hidden';
    next.classList.toggle('d-none', i === 3);
    send.classList.toggle('d-none', i !== 3);
    updateLogisticsUI();
    if (i === 3) renderReview();
  };

  stepBtns.forEach((b) => {
    b.addEventListener('click', () => {
      const target = Number(b.dataset.step);
      if (target < i) {
        i = target;
        showError('');
        showStep();
      } else if (target > i && validateStep(i)) {
        i = target;
        showStep();
      }
    });
  });

  w.addEventListener('change', updateLogisticsUI);
  w.addEventListener('input', updateLogisticsUI);

  next.addEventListener('click', () => {
    if (validateStep(i)) {
      i++;
      showStep();
      scrollTo({ top: 0, behavior: rm ? 'auto' : 'smooth' });
    }
  });

  prev.addEventListener('click', () => {
    if (i > 0) {
      i--;
      showError('');
      showStep();
      scrollTo({ top: 0, behavior: rm ? 'auto' : 'smooth' });
    }
  });

  w.addEventListener('submit', () => {
    send.disabled = true;
    send.textContent = 'Memproses pesanan...';
  });

  showStep();
})();
