<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readMode="readMode"
            
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"

            :SecuenciaEstancia="SecuenciaEstancia"
            :IdEvolucion="IdEvolucion"

            :items="items"
            :loading="loading"

            :evoluciones="evoluciones"

            :tiposReceta="TiposReceta"
            :byTypeReceta="byTypeReceta"
            :IdTipoRecetaAtencion="IdTipoRecetaAtencion"
            :title="title"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            @generaTicket="$refs.ResourceList.generaTicket($event)"
            @generaPrescripcion="$refs.ResourceList.generaPrescripcion($event)"
            :IdServicio="IdServicio"
            :IdFarmacia="IdFarmacia"

            :tiposReceta="TiposReceta"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaFarmForm.vue'
import ResourceList from './RecetaFarmList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number },
        IdMedico: { type: Number },

        SecuenciaEstancia: { type: Object, default: () => {} },
        IdEvolucion: { type: Number },


        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        IdFarmacia: { type: Number },

        evoluciones: { type: Array, default: () => [] },

        byTypeReceta: { type: Boolean, default: false },
        IdTipoRecetaAtencion: { type: Number, default: 2},
        title: { type:String }

    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            TiposReceta: null,
            loadedMeta: false
        }
    },
    
    async created(){
        if (this.byTypeReceta || this.IdTipoRecetaAtencion) await this.getMeta()
        
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: "getMetaTipoRecetaAtencion",
                    IdServicio: this.IdServicio
                };
                const { data } = await axios.get("/common", { params });
                this.TiposReceta = data;
                this.loadedMeta = true;
                
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
    }
}
</script>
