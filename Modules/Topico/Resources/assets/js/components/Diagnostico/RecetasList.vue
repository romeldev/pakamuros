<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <!-- <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b> -->
                <div width="120">
                    <v-text-field dense rounded small
                        type="tel" outlined clearable
                        label="N° Receta"
                        v-model="form.IdReceta"
                        hide-details="auto"
                        :loading="loading"
                        :error="form.errors.has('IdReceta')"
                        :error-messages="form.errors.get('IdReceta')"
                        append-icon="mdi-magnify"
                        @click:append="buscarReceta()"
                        @keyup.enter="buscarReceta()"
                        autofocus class="elevation-2 ml-1"
                    ></v-text-field>
                </div>
                <!-- {{ this.IdAtencion }} -->
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="px-0 py-0" v-if="items.length > 0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    :loading="loading"
                >   
                    <template v-slot:[`item.Dx`]="{ item }" >
                        <v-chip small outlined rounded>{{ item.Dx }}</v-chip> <br> <span>{{ item.NombreDx }}</span>
                    </template>
                    <template v-slot:[`item.actions`]="{ item }" >
                        <v-btn icon small @click="onSubmit(item)" title="Seleccionar">
                            <v-icon>mdi-hand-pointing-right</v-icon>
                        </v-btn>
                    </template>
                </v-data-table> 
            </v-card-text>
        </v-card>
    </div>
</template>

<script>
import { EventBus } from '../../Eventos/eventBus.js';
export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'RECETAS',
            loading: false,

            form: new Form({
                IdReceta: null,
                IdAtencion: this.IdAtencion,
                IdDiagnostico: null,
                IdSubclasificacionDx: 103,
            }),
            items: [],
            recetaInfo: null,
        }
    },

    computed: {

        headers() {
            const headers = [
                // { text: 'IdDiagnostico', value: 'IdDiagnostico', align: 'center', width: 120 },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'Tipo Dx', value: 'Dx', width: 280, align: 'center' },
            ];

            headers.push(
                { text: 'Acciones', value: 'actions', width: 95, align: 'center' }
            );
            return headers;
        }
    },

    mounted() {
        // this.buscarReceta();
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item})
        },

        async buscarReceta() {
            try {
                this.loading = true
                const params = {
                    IdReceta: this.form.IdReceta,
                }
                const {data} = await this.form.get('/topico/receta-topico', {params})
                if (data.data && data.data.length > 0) {
                    this.recetaInfo = data.data[0];  // Info principal
                    this.items = data.data[0].Detalles.map(item => ({
                        ...item,
                        // Formatear el nombre si es necesario
                        // Nombre: `${item.IdItem.toString().padStart(5, '0')} - ${item.Nombre.trim()}`
                    }));
                    } else {
                    this.recetaInfo = null;
                    this.items = [];
                    }
                // this.$emit('update:diagnosticos', this.items)
            } catch (error) {
                this.$toast('error', 'No se encontró la Receta')
            } finally {
                this.loading = false
            }
        },

        async onSubmit(item) {
            try {
                this.loading = true;
                
                const saveDiagnostico = {
                    IdAtencion: this.IdAtencion, // Del prop
                    IdDiagnostico: item.IdDiagnostico, // Del item seleccionado
                    IdSubClasificacionDx: 103, // Valor por defecto
                    IdClasificacionDx: this.IdClasificacionDx,
                };

                const response = await axios.post('/topico/diagnostico-guardar', saveDiagnostico);
                
                this.$toast('success', 'Diagnóstico guardado correctamente');
                EventBus.$emit('diagnostico-guardado'); // Emitir el evento
                this.$emit('diagnostico-guardado', response.data); // Emitir evento si necesitas notificar al padre
                
            } catch (error) {
                this.$toast('error', error.message || 'Error al guardar el diagnóstico');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

<style scoped>
</style>
