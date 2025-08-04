document.addEventListener('DOMContentLoaded', function () {
  if (typeof VANTA === 'undefined' || !VANTA.CLOUDS) return;

  const targets = document.querySelectorAll('.vanta-bg');

  targets.forEach((target) => {
    if (target.dataset.vantaInitialized) return;

    VANTA.CLOUDS({
      el: target,
      mouseControls: true,
      touchControls: true,
      minHeight: 200.00,
      minWidth: 200.00,
      skyColor: vantaOptions.skyColor,
      cloudColor: vantaOptions.cloudColor,
      speed: parseFloat(vantaOptions.speed)
    });

    target.dataset.vantaInitialized = 'true';
  });
});
