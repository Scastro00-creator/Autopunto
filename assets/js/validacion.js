// Validación en cliente (la validación definitiva siempre se repite en el servidor).
document.querySelectorAll('form[data-validate]').forEach(form => {
  form.addEventListener('submit', ev => {
    const errores = [];
    form.querySelectorAll('[required]').forEach(c => { if (!c.value.trim()) errores.push(`El campo «${c.dataset.label || c.name}» es obligatorio.`); });
    const email = form.querySelector('[type=email]');
    if (email && email.value && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value)) errores.push('El email no es válido.');
    const pass = form.querySelector('[name=password]'), pass2 = form.querySelector('[name=password2]');
    if (pass && pass2 && pass.value !== pass2.value) errores.push('Las contraseñas no coinciden.');
    if (pass && form.dataset.validate === 'registro' && pass.value.length < 8) errores.push('La contraseña debe tener al menos 8 caracteres.');
    const mat = form.querySelector('[name=matricula]');
    if (mat && mat.value && !/^[0-9A-Za-z\s-]{4,10}$/.test(mat.value)) errores.push('La matrícula no es válida.');
    let box = form.querySelector('.client-errors');
    if (!box) { box = document.createElement('div'); box.className = 'alert error client-errors'; form.prepend(box); }
    if (errores.length) { ev.preventDefault(); box.innerHTML = errores.join('<br>'); box.hidden = false; } else { box.hidden = true; }
  });
});
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
