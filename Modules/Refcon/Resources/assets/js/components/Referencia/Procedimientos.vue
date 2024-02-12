<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>PROCEDIMIENTOS</b>
            <v-btn x-small rounded class="primary ml-3" @click="openBuscarProcedimiento()">
                Buscar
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
                    <v-btn @click="removeItem(item)" icon small>
                        <v-icon>mdi-delete-empty-outline</v-icon>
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
        }
    },

    data() {
        return {
            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Grupo', value: 'Grupo' },
                { text: '', value: 'actions', width: 60, align: 'right' }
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
