<template>
    <div>
        <HistorialCirujano :IdAtencion="IdAtencion" :Atencion="Atencion"   :readMode="readMode"
             />
    </div>
</template>
<script>
import HistorialCirujano from './HistorialCirujano.vue'
import { mapState } from 'vuex';
export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
/*         programacionCqx: {
            type: Object,
            default: () => null
        }, */

        atencion: {
    type: Object,
    required: false,
    default: () => ({})
  }
    },
    components: {
        HistorialCirujano,
    },
    data() {
        return {

            form: new Form({
                  IdAtencion: null,
                   programacionCqx: null,
            }),
        }
    },
     mounted() {
           console.log("🆔 atencion:", this.atencion);
        this.$nextTick(() => {
            // console.log('anestesiologopadre', this.atencion);
            if (this.atencion.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx
            }
            this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            //console.log(' Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
    },
    

    computed: {
        ...mapState({
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
        }),
 
    },
    methods: {

        submited(event) {
            this.$emit('submited', { item: event.item, action: event.action })
        }

    }
}
</script>
