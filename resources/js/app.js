import Alpine from 'alpinejs';

Alpine.data('headerSearch', () => ({
    query: '',
    results: [],
    isLoading: false,
    isOpen: false,
    search() {
        const q = this.query.trim();
        if (q.length < 2) {
            this.results = [];
            this.isOpen = false;
            return;
        }
        this.isLoading = true;
        this.isOpen = true;
        fetch('/busca/sugestoes?q=' + encodeURIComponent(q))
            .then((res) => res.json())
            .then((data) => {
                this.results = data.results || [];
                this.isLoading = false;
            })
            .catch(() => {
                this.isLoading = false;
            });
    },
    clear() {
        this.query = '';
        this.results = [];
        this.isOpen = false;
    },
    onSubmit(e) {
        if (!this.query.trim()) {
            e.preventDefault();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
