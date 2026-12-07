(function () {
  function fmtWat(dateObj) {
    var pad = function (n) { return String(n).padStart(2, '0'); };
    return dateObj.getUTCFullYear() + '-' + pad(dateObj.getUTCMonth() + 1) + '-' + pad(dateObj.getUTCDate()) +
      ' ' + pad(dateObj.getUTCHours()) + ':' + pad(dateObj.getUTCMinutes()) + ' WAT (UTC+1)';
  }

  document.addEventListener('click', function (ev) {
    if (ev.target && ev.target.classList.contains('estreat-breach-calc')) {
      var wrap = ev.target.closest('.estreat-ndpa-widget');
      var val = wrap.querySelector('.estreat-breach-input').value;
      var out = wrap.querySelector('.estreat-result');
      if (!val) { out.textContent = 'Please select an awareness date and time in WAT.'; return; }
      var parts = val.split('T');
      var d = parts[0].split('-').map(Number);
      var t = parts[1].split(':').map(Number);
      // Treat input directly as WAT (UTC+1) wall-clock and add exactly 72 hours
      var watMs = Date.UTC(d[0], d[1] - 1, d[2], t[0], t[1]) + (72 * 3600 * 1000);
      out.textContent = 'NDPA Section 40 (72-hour) Deadline: ' + fmtWat(new Date(watMs));
    }

    if (ev.target && ev.target.classList.contains('estreat-car-calc')) {
      var wrap2 = ev.target.closest('.estreat-ndpa-widget');
      var dtVal = wrap2.querySelector('.estreat-car-date').value;
      var tier = wrap2.querySelector('.estreat-car-tier').value;
      var out2 = wrap2.querySelector('.estreat-result');
      if (tier === 'OHL') {
        out2.textContent = 'Under GAID 2025 Article 10, Ordinary-High Level (OHL) entities renew NDPC registration annually rather than filing a full annual CAR. Confirm your exact tier with a licensed DPCO.';
        return;
      }
      if (!dtVal) { out2.textContent = 'Please select your incorporation date.'; return; }
      var ndpaStart = new Date('2023-06-12T00:00:00Z');
      var inc = new Date(dtVal + 'T00:00:00Z');
      if (inc <= ndpaStart) {
        out2.textContent = 'GAID 2025 Article 10(7): Annual Compliance Audit Return due on or before 31 March each year through a licensed DPCO (late surcharge: 50% of filing fee under Article 10(9)).';
      } else {
        var firstDue = new Date(Date.UTC(inc.getUTCFullYear(), inc.getUTCMonth() + 15, inc.getUTCDate()));
        out2.textContent = 'GAID 2025 Article 10(8): First CAR due within 15 months of establishment (target date: ' + firstDue.toISOString().slice(0, 10) + '), followed by annual 31 March filings through a licensed DPCO.';
      }
    }
  });
})();
