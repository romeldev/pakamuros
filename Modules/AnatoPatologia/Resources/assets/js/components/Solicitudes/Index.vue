<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :Paciente="Paciente"
            :IdEvolucion="IdEvolucion"
            :evoluciones="evoluciones"
            :IdOrdenProcedimiento="IdOrdenProcedimiento"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
            :IdEvolucion="IdEvolucion"
            :evoluciones="evoluciones"
            :IdOrdenProcedimiento="IdOrdenProcedimiento"
        />
    </div>
</template>

<script>

import ResourceForm from './SolicitudesForm.vue'
import ResourceList from './SolicitudesList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        Paciente: { type: Object },
        readMode: { type: Boolean, default: false },
        IdEvolucion: { type: Number, default: null },
        evoluciones: { type: Array, default: () => [] },
        IdOrdenProcedimiento: { type: Number, default: null },
    },
    components: {
        ResourceForm,
        ResourceList,
    },
    data() {
        return {
            formularioAbierto: false // Controla si el formulario está abierto
        };
    },
    computed: {
        IdSolicitud() {
            return this.$route.query.IdSolicitud; // Leer el ID de solicitud desde query params
        }
    },
    methods: {
        onFormClose() {
            this.formularioAbierto = false; // Se ejecuta cuando el formulario se cierra
        },
    },
    mounted() {
        if (this.$route.query.IdSolicitud) {
            this.$nextTick(async () => {
                try {
                    const response = await axios.get(`/anatopatologia/solicitudes/${this.$route.query.IdSolicitud}`);

                    // Extraer los datos reales de la solicitud
                    const solicitud = response.data?.data ?? response.data;

                    if (solicitud) {
                        console.log('Datos de la solicitud obtenidos:', solicitud);
                        this.$refs.ResourceForm.open({
                            action: 'edit',
                            item: solicitud // Asegurar que no incluya un nivel extra de "data"
                        });
                    } else {
                        console.error('No se encontró la solicitud.');
                        this.$toast('error', 'No se encontraron datos de la solicitud.');
                    }
                } catch (error) {
                    console.error('Error al obtener los datos de la solicitud:', error);
                    this.$toast('error', 'Error al obtener la solicitud.');
                }
            });
        }
    }

}
</script>
