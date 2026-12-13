window.rachiCapitalForm = function (options = {}) {
    return {
        formSubmitted: false, formSubmitting: false, formError: '', formProtocol: '', copiedProtocol: false,
        formData: {nome:'', empresa:'', telefone:'', email:'', plano:options.plano || '', detalhes:''},
        capitalService: options.servico || 'Consultoria Human Capital', capitalServiceSlug: options.service_slug || '',
        async copyProtocol() {
            if (!this.formProtocol || !navigator.clipboard) return;
            try {
                await navigator.clipboard.writeText(this.formProtocol);
                this.copiedProtocol = true;
                setTimeout(() => { this.copiedProtocol = false; }, 2200);
            } catch (_) {}
        },
        async submitForm() {
            if (this.formSubmitting || this.formSubmitted) return;
            this.formError = '';
            if (!this.formData.nome.trim() || !this.formData.telefone.trim()) {
                this.formError = 'Preencha o nome e o contacto telefónico.';
                return;
            }
            this.formSubmitting = true;
            try {
                const response = await fetch('/api/capital/solicitar-cotacao', {
                    method:'POST', credentials:'same-origin',
                    headers:{'Content-Type':'application/json', 'Accept':'application/json'},
                    body:JSON.stringify({...this.formData, servico:this.capitalService, service_slug:this.capitalServiceSlug}),
                });
                const result = await response.json();
                if (!response.ok || !result.success || !result.protocol) {
                    this.formError = result.errors ? Object.values(result.errors).flat().join(' ') : (result.message || 'Não foi possível registar a solicitação.');
                    return;
                }
                this.formProtocol = result.protocol;
                this.formSubmitted = true;
                const channel = typeof BroadcastChannel !== 'undefined' ? new BroadcastChannel('rachi_request_channel') : null;
                if (channel) { channel.postMessage({unit:'capital', protocol:result.protocol}); channel.close(); }
            } catch (error) {
                this.formError = 'Não foi possível comunicar com o servidor. Tente novamente.';
            } finally {
                this.formSubmitting = false;
            }
        },
    };
};

window.rachiTalentForm = function () {
    return {
        submitted: false, submitting: false, error: '',
        data: { nome: '', telefone: '', email: '', especialidade: '', nivel: 'Pleno' },
        async submit() {
            if (this.submitting || this.submitted) return;
            this.error = '';
            if (!this.data.nome.trim() || !this.data.telefone.trim()) {
                this.error = 'Preencha o seu nome e contacto telefónico.';
                return;
            }
            this.submitting = true;
            try {
                const res = await fetch('/api/capital/talentos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(this.data),
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    this.error = json.message || 'Não foi possível registar a sua candidatura.';
                    return;
                }
                this.submitted = true;
            } catch (_) {
                this.error = 'Erro de ligação ao servidor. Tente novamente.';
            } finally {
                this.submitting = false;
            }
        },
    };
};

window.selectCapitalService = function (slug, title, plan) {
    const section = document.getElementById('solicitar-cotacao');
    if (section && window.Alpine) {
        const comp = window.Alpine.$data(section);
        if (comp) {
            if (slug !== undefined) comp.capitalServiceSlug = slug;
            if (title) comp.capitalService = title;
            if (plan) comp.formData.plano = plan;
            comp.formSubmitted = false;
        }
    }
    if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
};
