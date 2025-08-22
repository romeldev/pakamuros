<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>mdi-loupe</v-icon>
            <b>DIAGNÓSTICOS</b>
            <v-btn x-small rounded class="primary ml-2" v-if="!readonly" @click="openBuscarDiagnostico()">
                <v-icon left x-small>mdi-magnify</v-icon><span class="ml-n2">Buscar</span>
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="form.Diagnosticos"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >
                <template v-slot:[`item.Codigo`]="{ item, index }" >
                    {{ item.Codigo }}
                    <error-message class="ml-2" :message="form.errors.get(`Diagnosticos.${index}.Codigo`)"></error-message>
                </template>    
                <template v-slot:[`item.CodigoTipoDx`]="{ item, index }" >
                    
                    <select
                        :disabled="readonly"
                        v-model="item.CodigoTipoDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Diagnosticos.${index}.CodigoTipoDx`)
                        }"
                        :title="form.errors.get(`Diagnosticos.${index}.CodigoTipoDx`) || '' "
                    >
                        <option :value="null">Seleccionar</option>
                        <option
                            v-for="(x, key) in meta.tiposDx"
                            :key="key"
                            :value="x.value"
                            v-html="x.text"
                        ></option>
                    </select>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="removeItem(item)" icon x-small :disabled="readonly">
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <BuscarDiagnostico
            ref="BuscarDiagnostico"
            @click:select="handleBuscarDiagnostico"
            :closeAfterSelect="false"
        />
    </v-card>
</template>

<script>
import BuscarDiagnostico from './BuscarDiagnostico.vue'
export default {
    components: {
        BuscarDiagnostico
    },

    props: {
        form: {
            type: Object,
            required: true
        },

        meta: {
            type: Object,
            required: true
        },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { text: 'CIEX', value: 'Codigo', align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'CodigoTipoDx', width: 120, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' }
            ],
        }
    },

    methods: {
        openBuscarDiagnostico(){
            this.$refs.BuscarDiagnostico.open()
        },

        handleBuscarDiagnostico({item}) {
            const itemFound = this.form.Diagnosticos.find(x => x.Codigo === item.CodigoHis)

            if(itemFound) {
                this.$toast('warning', `El diagnóstico <b>${itemFound.Codigo}</b> ya está agregado.`)
                return
            }

            this.form.Diagnosticos.push({
                Codigo: item.CodigoHis,
                Descripcion: item.Descripcion,
                IdTipoDx: null,
            })

        },

        removeItem(item) {

            // verificar si el diagnostico no esta usando en un tratamiento
            const medicamentoFound = this.form.Tratamientos.find(x => x.CodigoDx === item.Codigo)
            if(medicamentoFound) {
                this.$store.dispatch("DIALOG_CONFIRM", {
                    title: "Eliminar Diagnóstico",
                    message: `Se eliminará tambien los tratamientos asociados, Desea continuar?`,
                    callback: () => {
                        this.removeTratamiento(item.Codigo)
                    },
                });
                //this.$toast('warning', `El diagnóstico <b>${item.Codigo}</b> está siendo usado en un tratamiento.`)
                return
            }
            const index = this.form.Diagnosticos.findIndex(x => x.Codigo === item.Codigo)
            this.form.Diagnosticos.splice(index, 1)
            //this.$toast('success', `El diagnóstico eliminado`)
        },

        removeTratamiento(codigoDx){
            const index = this.form.Diagnosticos.findIndex(x => x.Codigo === codigoDx)
            this.form.Diagnosticos.splice(index, 1)
            this.form.Tratamientos = this.form.Tratamientos.filter( item => item.CodigoDx !== codigoDx)
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
        background: rgb(230, 230, 230);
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
