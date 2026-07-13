export default (initial = {}) => ({
    values: {
        nombre: initial.nombre ?? '',
        precio: initial.precio ?? '',
        stock: initial.stock ?? '',
    },
    errors: {
        nombre: initial.errors?.nombre ?? '',
        precio: initial.errors?.precio ?? '',
        stock: initial.errors?.stock ?? '',
    },
    validateField(field) {
        const value = this.values[field];
        const rules = {
            nombre: () => {
                if (!value) return 'El nombre es obligatorio.';
                if (value.length > 255) return 'El nombre no puede superar 255 caracteres.';
                return '';
            },
            precio: () => {
                if (value === '' || value === null) return 'El precio es obligatorio.';
                if (isNaN(value) || Number(value) < 0) return 'El precio debe ser un número mayor o igual a 0.';
                return '';
            },
            stock: () => {
                if (value === '' || value === null) return 'El stock es obligatorio.';
                if (!Number.isInteger(Number(value)) || Number(value) < 0) return 'El stock debe ser un número entero mayor o igual a 0.';
                return '';
            },
        };

        this.errors[field] = rules[field] ? rules[field]() : '';
    },
    validateAll() {
        Object.keys(this.values).forEach((field) => this.validateField(field));
        return !Object.values(this.errors).some((message) => message);
    },
});
