<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex align-center py-2">
            <div class="flex-grow-1 text-center font-weight-bold">
                {{ title }}
            </div>
            <v-btn color="primary" @click="agregarFila" small>Agregar</v-btn>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:item.Nombre="{ item, index }">
                    <v-text-field v-model="item.Nombre" dense hide-details></v-text-field>
                </template>
                <template v-slot:item.Cantidad="{ item, index }">
                    <v-text-field v-model="item.Cantidad" dense hide-details></v-text-field>
                </template>
                <template v-slot:item.Observaciones="{ item, index }">
                    <v-text-field v-model="item.Observaciones" dense hide-details></v-text-field>
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        title: {
            type: String,
            default: 'IV. EQUIPOS BIOMÉDICOS'
        },
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        form: {
            type: Object,
            required: true
        },
        formKey: {
            type: String,
            required: true
        },
        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            apiResource: '/cqx/reporte-cirujano',
            loading: false,
            action: 'create',
            headers: [
                { text: 'NOMBRE', value: 'Nombre' },
                { text: 'CANTIDAD', value: 'Cantidad' },
                { text: 'OBSERVACIONES', value: 'Observaciones' },
                { text: '', value: 'actions', width: 50 }
            ]
        }
    },

    computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {}
        }),
        items() {
            return this.form[this.formKey]
        }
    },

    methods: {
        agregarFila() {
            if (!Array.isArray(this.form[this.formKey])) {
                this.$set(this.form, this.formKey, []);
            }
            this.form[this.formKey].push({ Nombre: '', Cantidad: '', Observaciones: '' });
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdReceta === item.IdReceta)
            this.items.splice(index, 1)
        },
    }
}
</script>