// calendarioManager.js

class CalendarioManager {
    constructor() {
        this.dataAtualCalendario = new Date();
        this.container = document.getElementById('calendario-eventos');
        this.init();
    }

    init() {
        if (!this.container) return;
        this.carregarEventosCalendario('week');
        this.setupDropdownFilters();
    }

    navegarSemana(direcao) {
        this.dataAtualCalendario.setDate(this.dataAtualCalendario.getDate() + (direcao * 7));
        const filtroAtual = document.querySelector('[data-filter].active')?.getAttribute('data-filter') || 'week';
        this.carregarEventosCalendario(filtroAtual);
    }

    irParaHoje() {
        this.dataAtualCalendario = new Date();
        const filtroAtual = document.querySelector('[data-filter].active')?.getAttribute('data-filter') || 'week';
        this.carregarEventosCalendario(filtroAtual);
    }

    async carregarEventosCalendario(filtro = 'week') {
        try {
            if (!this.container) return;
            const response = await fetch(`https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/eventos.php?filtro=${filtro}`);
            const json = await response.json();
            if (json.status !== 'success') throw new Error('Erro na resposta');
            const eventos = json.dados;
            const hoje = new Date();
            const dataBase = this.dataAtualCalendario || hoje;
            const primeiraData = new Date(dataBase);
            if (filtro === 'week') {
                const diaSemana = dataBase.getDay();
                const distanciaSegunda = (diaSemana + 6) % 7;
                primeiraData.setDate(dataBase.getDate() - distanciaSegunda);
            } else {
                primeiraData.setDate(dataBase.getDate() - 6);
            }
            const opcoesMes = [
                'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
                'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
            ];
            const ultimoDia = new Date(primeiraData);
            ultimoDia.setDate(primeiraData.getDate() + 6);
            const diaInicio = primeiraData.getDate();
            const mesInicio = opcoesMes[primeiraData.getMonth()];
            const diaFim = ultimoDia.getDate();
            const mesFim = opcoesMes[ultimoDia.getMonth()];
            const anoFim = ultimoDia.getFullYear();
            const tituloTexto =
                mesInicio === mesFim
                    ? `${diaInicio} a ${diaFim} de ${mesFim} de ${anoFim}`
                    : `${diaInicio} de ${mesInicio} a ${diaFim} de ${mesFim} de ${anoFim}`;
            const tituloMesAno = `
              <div class="calendar-header-modern mb-4">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="calendar-title-section">
                    <h4 class="mb-1 fw-bold">Calendário de Eventos</h4>
                    <div class="calendar-period d-flex align-items-center">
                      <i class="fas fa-calendar-alt me-2 text-primary"></i>
                      <span class="period-text">${tituloTexto}</span>
                    </div>
                  </div>
                  <div class="calendar-actions">
                    <button class="btn btn-outline-primary btn-sm me-2" id="btnSemanaAnterior">
                      <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn btn-outline-primary btn-sm me-2" id="btnSemanaProxima">
                      <i class="fas fa-chevron-right"></i>
                    </button>
                    <button class="btn btn-primary btn-sm" id="btnIrParaHoje">
                      <i class="fas fa-home me-1"></i>Hoje
                    </button>
                  </div>
                </div>
              </div>
            `;
            const diasSemana = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];
            const header = `
              <div class="calendar-days-header row g-1 mb-3">
                ${diasSemana.map(dia =>
                  `<div class="col">
                    <div class="text-center py-2 fw-bold text-uppercase small ${['Sábado', 'Domingo'].includes(dia) ? 'text-muted' : 'text-light'}">
                      ${dia}
                    </div>
                  </div>`
                ).join('')}
              </div>
            `;
            const diasComEventos = new Array(7).fill('<div class="col"></div>');
            for (let i = 0; i < 7; i++) {
                const diaAtual = new Date(primeiraData);
                diaAtual.setDate(primeiraData.getDate() + i);
                const diaNumero = diaAtual.getDate();
                const dataFormatada = diaAtual.toISOString().split('T')[0];
                const eventosDoDia = eventos.filter(ev => ev.data === dataFormatada);
                const isToday = diaAtual.toDateString() === hoje.toDateString();
                const isWeekend = diaAtual.getDay() === 0 || diaAtual.getDay() === 6;
                let eventosHTML = '';
                eventosDoDia.forEach((ev, index) => {
                  if (index < 3) {
                    const cor = ev.cor || 'primary';
                    eventosHTML += `
                      <div class="event-item mb-1 bg-${cor} bg-opacity-25 border border-${cor} border-opacity-50 rounded-2 px-2 py-1 small position-relative"
                           style="font-size: 0.75rem; line-height: 1.2; cursor: pointer; transition: all 0.2s ease; color: inherit;"
                           title="${ev.hora} - ${ev.nome_evento}">
                        <div class="d-flex align-items-center">
                          <span class="me-1 fw-bold" style="font-size: 0.7rem;">${ev.hora}</span>
                          <span class="text-truncate">${ev.nome_evento}</span>
                        </div>
                      </div>`;
                  }
                });
                if (eventosDoDia.length > 3) {
                  eventosHTML += `
                    <div class="more-events text-center small text-muted mt-1" 
                         style="font-size: 0.7rem; cursor: pointer;"
                         title="Clique para ver todos os eventos">
                      +${eventosDoDia.length - 3} mais
                    </div>`;
                }
                const blocoDia = `
                  <div class="col">
                    <div class="calendar-day-container h-100 p-2 rounded-3 position-relative" 
                         style="
                            border: 1px solid ${isToday ? '#0d6efd' : '#444'};
                            min-height: 120px;
                            transition: all 0.2s ease;
                            ${isToday ? 'box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);' : ''}
                         "
                         data-date="${dataFormatada}">
                      <div class="day-number-container text-center mb-2">
                        <div class="day-number rounded-circle d-inline-flex align-items-center justify-content-center fw-bold
                                    ${isToday ? 'bg-primary text-white' : isWeekend ? 'text-muted' : 'text-light'}" 
                             style="width: 32px; height: 32px; font-size: 0.9rem;">
                          ${diaNumero}
                        </div>
                        ${isToday ? '<div class="small text-primary fw-bold" style="font-size: 0.65rem;">HOJE</div>' : ''}
                      </div>
                      <div class="events-container">
                        ${eventosHTML}
                      </div>
                      ${eventosDoDia.length === 0 ? 
                        `<div class="no-events text-center text-muted small" style="font-size: 0.7rem; opacity: 0.6;">
                          Nenhum evento
                        </div>` : ''}
                    </div>
                  </div>
                `;
                const indiceSemana = (diaAtual.getDay() + 6) % 7;
                diasComEventos[indiceSemana] = blocoDia;
            }
            const grid = `<div class="calendar-grid row g-1">${diasComEventos.join('')}</div>`;
            this.container.innerHTML = tituloMesAno + header + grid;
            setTimeout(() => {
                document.getElementById('btnSemanaAnterior')?.addEventListener('click', () => this.navegarSemana(-1));
                document.getElementById('btnSemanaProxima')?.addEventListener('click', () => this.navegarSemana(1));
                document.getElementById('btnIrParaHoje')?.addEventListener('click', () => this.irParaHoje());
            }, 100);
        } catch (e) {
            console.error('Erro ao carregar eventos:', e);
            if (this.container) {
                this.container.innerHTML = `
                    <div class="alert alert-danger text-center" role="alert">
                      <i class="fas fa-exclamation-triangle me-2"></i>
                      Erro ao carregar o calendário. Tente novamente.
                    </div>
                `;
            }
        }
    }

    setupDropdownFilters() {
        document.querySelectorAll('[data-filter]').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('[data-filter]').forEach(el => el.classList.remove('active'));
                item.classList.add('active');
                const filtro = item.getAttribute('data-filter');
                document.getElementById('calendarFilterDropdown').textContent = item.textContent;
                this.carregarEventosCalendario(filtro);
            });
        });
    }
}

export default CalendarioManager; 
