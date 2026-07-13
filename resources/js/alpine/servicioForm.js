export default (initial = {}) => ({
    values: {
        nombre: initial.nombre ?? '',
        precio: initial.precio ?? '',
        duracion: initial.duracion ?? '',
    },
    errors: {
        nombre: initial.errors?.nombre ?? '',
        precio: initial.errors?.precio ?? '',
        duracion: initial.errors?.duracion ?? '',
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
            duracion: () => {
                if (value === '' || value === null) return 'La duración es obligatoria.';
                if (!Number.isInteger(Number(value)) || Number(value) < 1) return 'La duración debe ser un número entero mayor o igual a 1.';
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
