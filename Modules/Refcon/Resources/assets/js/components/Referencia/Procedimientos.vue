<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>mdi-tools</v-icon>
            <b>PROCEDIMIENTOS</b>
            <v-btn x-small rounded class="primary ml-2" v-if="!readonly" @click="openBuscarProcedimiento()">
                <v-icon left x-small>mdi-magnify</v-icon><span class="ml-n2">Buscar</span>
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="form.Procedimientos"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="removeItem(item)" icon :disabled="readonly" x-small>
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <BuscarProcedimiento
            ref="BuscarProcedimiento"
            @click:select="handleBuscarProcedimiento"
            :closeAfterSelect="false"
        />
    </v-card>
</template>

<script>
import BuscarProcedimiento from './BuscarProcedimiento.vue'
export default {
    components: {
        BuscarProcedimiento
    },

    props: {
        form: {
            type: Object,
            required: true
        },
        readonly: { type: Boolean, default: false },
        clearable: { type: Boolean, default: false },
    },

    data() {
        return {
            headers: [
                { text: 'Código', value: 'Codigo', align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Grupo', value: 'Grupo', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 60, align: 'center' }
            ],
        }
    },

    methods: {
        openBuscarProcedimiento(){
            this.$refs.BuscarProcedimiento.open()
        },

        handleBuscarProcedimiento({item}) {
            const itemFound = this.form.Procedimientos.find(x => x.Codigo === item.Codigo)

            if(itemFound) {
                this.$toast('warning', `El procedmiento <b>${itemFound.Codigo}</b> ya está agregado.`)
                return
            }

            this.form.Procedimientos.push({
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                Grupo: item.Grupo,
            })
        },

        removeItem(item) {
            const index = this.form.Procedimientos.findIndex(x => x.Codigo === item.Codigo)
            this.form.Procedimientos.splice(index, 1)
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;

        background: rgb(211, 211, 211);
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
