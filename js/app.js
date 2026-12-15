const filtros = document.getElementById('filtros');
if (filtros) {
  const lista = document.getElementById('lista');
  const estado = document.getElementById('estado');
  let turno = 0;

  function crear(etiqueta, texto) {
    const el = document.createElement(etiqueta);
    el.textContent = texto; // textContent evita XSS
    return el;
  }

  async function cargar() {
    const miTurno = ++turno;
    try {
      const res = await fetch('api.php?' + new URLSearchParams(new FormData(filtros)));
      if (res.status === 401) { location.href = 'login.php'; return; }
      if (!res.ok) throw new Error();
      const datos = await res.json();
      if (miTurno !== turno) return; // ignora respuestas viejas
      lista.replaceChildren();
      estado.textContent = datos.movimientos.length ? `Mostrando ${datos.movimientos.length} de ${datos.total} movimientos.`
        : (Number(datos.total) ? 'Sin resultados para esa búsqueda.' : 'Aún no tienes movimientos. Registra el primero.');
      for (const m of datos.movimientos) {
        const li = document.createElement('li');
        const info = crear('span', `${m.tipo === 'gasto' ? 'Gasto' : 'Ingreso'} · ${m.fecha} · ${m.categoria} · ${m.descripcion || ''}`);
        const monto = crear('strong', (m.tipo === 'gasto' ? '-' : '+') + '$' + m.monto);
        monto.className = m.tipo;
        const editar = crear('a', 'Editar');
        editar.href = 'movimiento.php?id=' + m.id;
        const form = document.createElement('form');
        form.method = 'post';
        form.action = 'borrar.php';
        const id = document.createElement('input');
        id.type = 'hidden'; id.name = 'id'; id.value = m.id;
        form.append(id, crear('button', 'Borrar'));
        form.lastChild.className = 'peligro';
        form.onsubmit = () => confirm('¿Borrar este movimiento?');
        li.append(info, monto, editar, form);
        lista.append(li);
      }
    } catch (err) {
      estado.textContent = 'No se pudieron cargar los datos. Intenta de nuevo.';
    }
  }
  filtros.addEventListener('input', cargar);
  filtros.addEventListener('submit', ev => ev.preventDefault());
  cargar();
}
