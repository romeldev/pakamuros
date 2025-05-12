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
                <template v-slot:item.nombre="{ item, index }">
                    <v-text-field v-model="item.nombre" dense hide-details></v-text-field>
                </template>
                <template v-slot:item.descripcion="{ item, index }">
                    <v-text-field v-model="item.descripcion" dense hide-details></v-text-field>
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
            default: 'IIII. EQUIPOS BIOMEDICOS'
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
            headers: [
                { text: 'Nombre', value: 'nombre' },
                { text: 'Descripción', value: 'descripcion' },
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
            this.form[this.formKey].push({ nombre: '', descripcion: '' })
        },
        removeItem(item) {
            const index = this.items.findIndex(x => x.IdReceta === item.IdReceta)
            this.items.splice(index, 1)
        },
    }
}
</script>