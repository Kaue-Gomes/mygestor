// filtroDashboard.js

class FiltroDashboard {
    constructor() {
        this.periodo = '7dias';
        this.agrupamento = 'diario';
        this.listeners = [];
    }

    setPeriodo(novoPeriodo) {
        this.periodo = novoPeriodo;
        this._notificar();
    }

    setAgrupamento(novoAgrupamento) {
        this.agrupamento = novoAgrupamento;
        this._notificar();
    }

    getPeriodo() {
        return this.periodo;
    }

    getAgrupamento() {
        return this.agrupamento;
    }

    onChange(listener) {
        this.listeners.push(listener);
    }

    _notificar() {
        this.listeners.forEach(fn => fn(this.periodo, this.agrupamento));
    }
}

const filtroDashboard = new FiltroDashboard();
export default filtroDashboard; 
