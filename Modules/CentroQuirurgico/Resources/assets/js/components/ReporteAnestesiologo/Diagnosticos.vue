<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <!-- <BuscarDiagnosticoDialog
                ref="BuscarDiagnosticoDialog"
                @select="handleBuscarDiagnostico"
                :close-after-select="false"
                v-if="!readonly"
            /> -->
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                hide-default-footer>
                <template v-slot:[`item.DiagnosticosCirujanos`]="{ item }">
                    <div v-if="item.DiagnosticosCirujanos && item.DiagnosticosCirujanos.length > 0">
                        <div v-for="(dx, i) in item.DiagnosticosCirujanos" :key="i">
                          {{ dx.Codigo }}
                        </div>
                    </div>
                    <div v-else>Sin Diagnósticos</div>
                </template>
                <template v-slot:[`item.Descripcion`]="{ item }">
                    <div v-if="item.DiagnosticosCirujanos && item.DiagnosticosCirujanos.length > 0">
                        <div v-for="(dx, i) in item.DiagnosticosCirujanos" :key="i">
                            <!-- <b>{{ dx.Descripcion }}</b>  -->
                            {{ dx.Descripcion }}
                        </div>
                    </div>
                    <div v-else>Sin Diagnósticos</div>
                </template>
                <!-- <template v-slot:[`item.actions`]="{ item }">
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
            default: 'DIAGNÓSTICOS POST QUIRÚRGICOS'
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
        }
    },

    data() {
        return {
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            items: [],


            headers: [
                { text: 'Código', value: 'DiagnosticosCirujanos' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    // computed: {
    //     items() {
    //         return this.form[this.formKey]
    //     },

    //     procedimientos() {
    //         return this.form.Procedimientos
    //     }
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
        handleBuscarDiagnostico(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdDiagnostico === item.IdDiagnostico)

            if(foundItem) {
                this.$toast('warning', `El diagnóstico ${item.Codigo} ya ha sido agregado`)
                return
            }

            this.items.push({
                IdDiagnostico: item.IdDiagnostico,
                Codigo: item.Codigo,
                Descripcion: item.Descripcion
            })
        },

        removeItem(item) {
            // valida que el diagnostico no se este usando en las cirugias
            const foundProcedimientos = this.procedimientos.filter(i => i.IdDiagnostico === item.IdDiagnostico)
            if(foundProcedimientos.length) {
                const codigos = foundProcedimientos.map(x => x.Codigo).join(', ')
                this.$toast('warning', `El diagnóstico ${item.Codigo} no puede ser eliminado porque está siendo usado el los procedimientos (${codigos})`)
                return
            }

            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style>

</style>