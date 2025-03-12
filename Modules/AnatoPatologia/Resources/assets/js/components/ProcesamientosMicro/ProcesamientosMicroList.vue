<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left small>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <!-- <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="tieneAlta"
                :disabled="!itemsLoaded">
             && !tieneAlta
                <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
            </v-btn>-->
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        :loading="loading"
                    >   <template v-slot:[`item.CodigoMuestra`]="{ item }">
                            <v-chip small dark class="anatoPato">{{ item.CodigoMuestra }}</v-chip>
                        </template>
                        <template v-slot:[`item.EstadoPro`]="{ item }">
                            <v-chip small dark :color="chipColor(item.EstadoPro)">
                                {{ chipLabel(item.EstadoPro) }}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="eliminarEditar(item)" @click="clickCrud('edit', item, index )">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="(item.EstadoPro == 1 && item.detallesInf &&
                                        (
                                        Object.entries(item.detallesInf)
                                            .filter(([key]) => !['DiagnosticosSoli', 'RelatoEnf', 'SintPrincipal'].includes(key)) // Excluir DiagnosticosSoli
                                            .some(([_, value]) => value !== null && value !== undefined &&
                                            (Array.isArray(value) ? value.length > 0 : true)
                                            )
                                        )
                                    )" @click="revertirInforme(item.IdInforme)">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-arrow-left-top-bold</v-icon>
                                            Revertir
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="eliminarEditar(item)" @click="clickCrud('delete', item, index )">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on, attrs }">
                                        <v-btn
                                            v-bind="attrs"
                                            v-on="on"
                                            small
                                            icon
                                            :disabled="!(item.EstadoPro == 1 && item.detallesInf &&
                                                (
                                                Object.entries(item.detallesInf)
                                                    .filter(([key]) => !['DiagnosticosSoli', 'RelatoEnf', 'SintPrincipal'].includes(key)) // Excluir los tres campos
                                                    .some(([_, value]) => value !== null && value !== undefined &&
                                                        (Array.isArray(value) ? value.length > 0 : true)
                                                    )
                                                ) &&
                                                (item.IdTipoSolicitud == 3 || (item.detallesInf.Diagnosticos != null && item.detallesInf.Diagnosticos !== undefined &&
                                                    (Array.isArray(item.detallesInf.Diagnosticos) ? item.detallesInf.Diagnosticos.length > 0 : true)
                                                ))
                                            )"
                                            @click="finalizarSolicitud(item.IdInforme)"
                                        >
                                            <v-icon color="primary" size="25">mdi-send-circle</v-icon>
                                        </v-btn>
                                    </template>
                                    <span>FINALIZAR</span>
                                </v-tooltip>
                        </template>
                    </v-data-table>
            </v-card-text>
    </v-card>
</template>

<script>
import { EventBus } from '../../Eventos/eventBus.js';
export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'mdi-microscope',
            title: 'MICROSCOPÍA',
            apiResource: '/anatopatologia/microscopia',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdInforme', align: 'center' },
                { text: 'Nombre Solicitud', value: 'nombreSolicitud' },
                { text: 'Código Muestra', value: 'CodigoMuestra', align: 'center' },
                { text: 'Fecha Recepción', value: 'FechaRecepcion', align: 'center' },
                { text: 'Estado', value: 'EstadoPro', align: 'center' },
                { text: 'Usuario', value: 'nombreUsuario' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            form: new Form({
            }),

            items: [],
            itemsLoaded: false,
        }
    },
    mounted() {
        this.getData()
    },
    created() {
        // Escuchar el evento 'solicitud-procesada' de Solicitudes a Procesamientos
        EventBus.$on('solicitud-procesada', this.actualizarVista);
        // Escuchar el evento 'revertir-resultado' de Resultados a Procesamientos
        EventBus.$on('revertir-resultado', this.actualizarVista);
    },
    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
    },
    methods: {
        eliminarEditar(item) {
            return item.EstadoPro == 1 && item.detallesSub.UsuarioLamina != null;
        },
        
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },
        actualizarVista() {
            this.getData(); // Actualizar la vista
        },
        chipColor(estado) {
            const colores = {
                0: "primary",  // Pendiente → Azul
                1: "orange",   // En Proceso → Naranja
                2: "green"     // Finalizado → Verde
            };
            return colores[estado] ?? "cyan"; // Si es null u otro valor, color warning
        },
        chipLabel(estado) {
            const etiquetas = {
                0: "Pendiente",
                1: "En Proceso",
                2: "Finalizado"
            };
            return etiquetas[estado] ?? "Sin estado"; // Si es null, mostrar "Sin estado"
        },
        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.itemsLoaded = true

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        async finalizarSolicitud(id) {
            try {
                this.loading = true; // Activar el estado de carga

                // Usar this.apiResource para construir la URL
                const response = await axios.post(`${this.apiResource}/${id}/finalizar`);

                if (response.data.message) {
                    // Mostrar mensaje de éxito
                    this.$toast('success', response.data.message);

                    // Actualizar la lista de solicitudes
                    // await this.getData(); // Recargar los datos
                }
                this.getData()

                EventBus.$emit('informe-finalizado'); // Emitir el evento

            } catch (error) {
                // Mostrar mensaje de error
                console.error(error.message);
                this.$toast('error', error.response?.data?.message || 'Error al finalizar la solicitud');
            } finally {
                this.loading = false; // Desactivar el estado de carga
            }
        },
        async revertirInforme(id) {
            try {
                this.loading = true; // Activar el estado de carga

                // Usar this.apiResource para construir la URL
                const response = await axios.post(`${this.apiResource}/${id}/revertirInforme`);

                if (response.data.message) {
                    // Mostrar mensaje de éxito
                    this.$toast('warning', response.data.message);

                    // Actualizar la lista de solicitudes
                    // await this.getData(); // Recargar los datos
                }
                this.getData()

                EventBus.$emit('informe-revertido');

            } catch (error) {
                // Mostrar mensaje de error
                console.error(error.message);
                this.$toast('error', error.response?.data?.message || 'Error al revertir el Procesamiento');
            } finally {
                this.loading = false; // Desactivar el estado de carga
            }
        },
        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdInforme==item.IdInforme)
                // this.items.splice(index, 1, item)
                this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdInforme==item)
                this.items.splice(index, 1)
                this.getData()
                //agregar evento para cambiar de estado en Solicitudes
                EventBus.$emit('informe-eliminado');
            }else{
                //this.items.unshift(item)
                //this.items.push(item)
                this.getData()
            }
        },

    },
    beforeDestroy() {
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('solicitud-procesada', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('revertir-resultado', this.actualizarVista);
    }
}
</script>

<style scoped>

</style>
