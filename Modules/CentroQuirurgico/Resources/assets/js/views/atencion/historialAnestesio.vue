<template>
    <div>
        <ResourceEdit ref="ResourceEdit" @click:crud="handleCrud" @submited="$refs.ResourceList.updateItem($event)"
            v-if="programacionCqx" :programacionCqx="programacionCqx" :programacion="programacion"
            :IdProgramacion="programacionCqx.IdProgramacion" :atencion="atencion" :IdAtencion="IdAtencion"
            :readMode="readMode" />
        <ResourceList ref="ResourceList" @click:crud="handleCrud" @submited="submited" :readMode="readMode"
            v-if="programacionCqx" :programacionCqx="programacionCqx" :programacion="programacion"
            :IdProgramacion="programacionCqx.IdProgramacion" :atencion="atencion" :IdAtencion="IdAtencion" />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import ResourceList from '../../components/Historial/HistorialAnestesiologia.vue'
import ResourceEdit from '../../components/Anestesiologo/DetalleAnestesiologo.vue'


export default {
    components: {
        ResourceList,
        ResourceEdit
    },

    props: {
        IdAtencion: {
            type: Number,
            required: true
        },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            programacionCqx: null,
            submited: false,
            form: new Form({
                IdReporteCirujano: null,
                IdProgramacion: null,
                IdAtencion: null,
            }),
        }
    },
    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion
        })
    },
    async mounted() {
        if (!this.atencion || this.atencion.IdAtencion !== this.IdAtencion) {
            await this.$store.dispatch('cqx/atencion/fetchData', this.IdAtencion)
        }
        this.$nextTick(() => {
            console.log('anestesiologopadre', this.atencion);
            if (this.atencion.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx
            }
            this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            //console.log(' Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
        console.log(' atencion cargada:', this.atencion)
        console.log(' programacion cargada:', this.programacion)
    },
    methods: {

        // submited(event){
        //     this.$emit('submited', { item: event.item, action : event.action })
        // }
        handleCrud(event) {
            if (event.action === 'show') {
                this.readMode = true
                this.$refs.ResourceEdit.open2(event)
            } else if (event.action === 'edit') {
                this.readMode = false
                this.$refs.ResourceEdit.open2(event)
            } else if (['delete', 'create', 'cerrarnota'].includes(event.action)) {
                this.readMode = false
                this.$refs.ResourceForm.open(event)
            } else {
                this.readMode = false
                this.$refs.ResourceForm.open(event)
            }
        },


        closeEditForm() {
            this.isEditing = false;
            this.currentItem = null;
        }

    }

}
</script>

<style></style>