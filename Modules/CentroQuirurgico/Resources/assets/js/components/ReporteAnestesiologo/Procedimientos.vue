<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <!-- <BuscarServicioDialog
                ref="BuscarServicioDialog"
                @select="handleBuscarServicio"
                :close-after-select="false"
                v-if="!readonly"
            />  -->
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:[`item.ProcedimientosCirujanos`]="{ item }">
                    <div v-if="item.ProcedimientosCirujanos && item.ProcedimientosCirujanos.length > 0">
                        <div v-for="(dx, i) in item.ProcedimientosCirujanos" :key="i">
                            {{ dx.Codigo }}
                        </div>
                    </div>
                    <div v-else>Sin Diagnósticos</div>
                </template>
                <template v-slot:[`item.Tipo`]="{ item }">
                    <div v-if="item.ProcedimientosCirujanos && item.ProcedimientosCirujanos.length > 0">
                        <div v-for="(dx, i) in item.ProcedimientosCirujanos" :key="i">
                            {{ dx.Tipo }}
                        </div>
                    </div>
                    <div v-else>Sin Diagnósticos</div>
                </template>
                <template v-slot:[`item.Nombre`]="{ item }">
                    <div v-if="item.ProcedimientosCirujanos && item.ProcedimientosCirujanos.length > 0">
                        <div v-for="(dx, i) in item.ProcedimientosCirujanos" :key="i">
                            {{ dx.Nombre }}
                        </div>
                    </div>
                    <div v-else>Sin Diagnósticos</div>
                </template>



                <!-- <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template> -->
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {
    props: {
        IdCuenta: {
            type: [String, Number],
            required: true,
        },
        title: {
            type: String,
            default: 'CIRUGÍAS REALIZADAS'
        },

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
        },
    },

    data() {
        return {
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            items: [],

            headers: [
                { text: 'Código', value: 'ProcedimientosCirujanos' },
             //   { text: 'Dx', value: 'Diagnostico'},
                { text: 'Tipo', value: 'Tipo' },
                { text: 'Nombre', value: 'Nombre' },
                { text: '', value: 'actions'}
            ],

            tiposDx: [
                { text: 'A', value: 'A' },
                { text: 'B', value: 'B' },
                { text: 'C', value: 'C' },
                { text: 'D', value: 'D' },
            ]
        }
    },

    // computed: {
    //     items() {
    //         return this.form[this.formKey]
    //     },

    //     diagnosticos() {
    //         return this.form.Diagnosticos
    //     },
    // },
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
            //   programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,
            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }


        }),

    },
    mounted() {
        console.log("IdProgramacion actual:", this.IdProgramacion); // 👈 Verificar antes de llamar a getData()
        this.getData();
    },


    methods: {
        async getData() {
            try {
                this.loading = true;
                const { data } = await axios.get(this.apiResource, {
                    params: {
                        BuscarTexto: this.IdCuenta,
                    },
                });
                console.log('Datos recibidos:', data);
                this.items = [data.data];
            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },
        handleBuscarServicio(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdProducto === item.IdProducto)

            if(foundItem) {
                this.$toast('warning', `La cirugía ${item.Codigo} ya ha sido agregada`)
                return
            }

            this.items.push({
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                Nombre: item.Nombre,

                IdDiagnostico: null,
                Tipo: null,
            })
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
        background-color: #D7D7D7 !important;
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
