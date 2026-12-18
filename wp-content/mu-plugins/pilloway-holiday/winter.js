(() => {
  const root = document.querySelector('.pw-holiday');
  if (!root) return;
  const snow = root.querySelector('.pw-snow');
  for (let i = 0; i < 68; i++) {
    const flake = document.createElement('i');
    flake.style.cssText = `left:${i*37%101}%;font-size:${i%5 ? 9+i%14 : 14+i%10}px;opacity:${.35+i%6*.11};animation-duration:${7+i%9}s;animation-delay:-${i*1.873%13}s`;
    flake.textContent = i%5 ? '•' : '❄';
    snow.append(flake);
  }
})();
