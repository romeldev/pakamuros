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
                                    <v-list-item v-if="editar(item)" @click="clickCrud('edit', item, index )">
                                        <!-- String(item.detallesInf.UsuarioMacro) === String($user().IdEmpleado)) -->
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="revertir(item)" @click="revertirInforme(item.IdInforme)">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-arrow-left-top-bold</v-icon>
                                            Revertir
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="eliminar(item)" @click="clickCrud('delete', item, index )">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                                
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
            icon: 'mdi-content-cut',
            title: 'MACROSCOPÍA',
            apiResource: '/anatopatologia/informes',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdInforme', align: 'center' },
                { text: 'Nombre Solicitud', value: 'nombreSolicitud' },
                { text: 'Código Muestra', value: 'CodigoMuestra', align: 'center' },
                { text: 'Fecha Recepción', value: 'FechaRecepcion', align: 'center' },
                { text: 'Estado', value: 'EstadoPro', align: 'center' },
                { text: 'Usuario Recepción', value: 'nombreUsuario' },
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
        
        // Escuchar el evento 'detalle-subproceso-editado' de Solicitudes a Procesamientos
        EventBus.$on('detalle-subproceso-editado', this.actualizarVista);
        // Escuchar el evento 'detalle-subproceso-eliminado' de Solicitudes a Procesamientos
        EventBus.$on('detalle-subproceso-eliminado', this.actualizarVista);
        // Escuchar el evento 'detalle-micro-editado' en Microscopia
        EventBus.$on('detalle-micro-editado', this.actualizarVista);
        // Escuchar el evento 'detalle-micro-eliminado' en Microscopia
        EventBus.$on('detalle-micro-eliminado', this.actualizarVista);

        // Limpiar el listener cuando el componente se destruye
        EventBus.$on('informe-finalizado', this.actualizarVista);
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
        editar(item) {
            // Primera parte de tu lógica original
            if (item.EstadoPro !== 1 || item.IdTipoSolicitud === 3) {
                return false;
            }

            // Segunda parte (lógica de tipos de solicitud)
            let condicionPrincipal = false;

            if ([1, 4].includes(item.IdTipoSolicitud)) {
                condicionPrincipal = item.detallesSub.UsuarioTejido == null;
            } 
            else if ([3, 5].includes(item.IdTipoSolicitud)) {
                condicionPrincipal = item.detallesSub.UsuarioColoracion == null;
            }
            else if ([2, 6].includes(item.IdTipoSolicitud)) {
                condicionPrincipal = item.detallesSub.UsuarioCorte == null;
            }

            // Tercera parte (nueva condición que estaba en el v-if)
            const condicionAdicional = (
                item.detallesInf?.UsuarioMacro == null || 
                item.detallesMicro?.UsuarioMicro != null || 
                item.detallesCervico?.UserCervico != null
            );

            // Combinamos ambas condiciones
            return condicionPrincipal || condicionAdicional;
        },
        revertir(item) {
            // Condición 1: EstadoPro == 1, IdTipoSolicitud != 3 y UsuarioDescribe == null
            const condition1 = item.EstadoPro == 1 && 
                            item.IdTipoSolicitud != 3 && 
                            item.detallesInf.UsuarioDescribe == null;

            // Condición 2: IdTipoSolicitud == 3 y UsuarioColoracion == null
            const condition2 = item.IdTipoSolicitud == 3 && 
                            item.detallesSub.UsuarioColoracion == null;

            // Mostrar el botón si se cumple alguna de las condiciones
            return condition1 || condition2;
        },
        eliminar(item) {
            // Verificar el estado, el tipo de solicitud y que UsuarioDescribe no sea null
            if (item.EstadoPro !== 1 || item.IdTipoSolicitud === 3 || item.detallesInf.UsuarioDescribe == null) {
                return false;
            }

            // Verificar condiciones específicas para tipos de solicitud 4 y 5
            if ([4, 5].includes(item.IdTipoSolicitud)) {
                return item.detallesSub.UsuarioColoracion == null;
            }

            // Verificar condiciones específicas para tipos de solicitud 1, 2 y 6
            if ([2].includes(item.IdTipoSolicitud)) {
                return item.detallesSub.UsuarioCorte == null;
            }
            if ([1, 2, 6].includes(item.IdTipoSolicitud)) {
                return item.detallesSub.UsuarioTejido == null;
            }

            // Si no cumple ninguna condición, no mostrar el botón
            return false;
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
                EventBus.$emit('detalle-macro-editado');
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdInforme==item)
                this.items.splice(index, 1)
                this.getData()
                //agregar evento para cambiar de estado en Solicitudes
                EventBus.$emit('detalle-macro-eliminado');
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
        EventBus.$off('detalle-subproceso-editado', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('detalle-subproceso-eliminado', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye ---
        EventBus.$off('detalle-micro-editado', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye ---
        EventBus.$off('detalle-micro-eliminado', this.actualizarVista);

        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('informe-finalizado', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('revertir-resultado', this.actualizarVista);
    }
}
</script>

<style scoped>

</style>
