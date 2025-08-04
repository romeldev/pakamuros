<template>
    <div>
        <v-btn
            color="susalud"
            x-small
            rounded
            outlined
            :loading="isLoading"
            @click="open"
        >
            <v-icon small>mdi-magnify</v-icon>
            SUSALUD
        </v-btn>

        <ConsultaAsegurado
            ref="ConsultaAsegurado"
            :isLoading.sync="isLoading"
            @select="onSelect($event)"
        />

    </div>
</template>

<script>
import { mapState } from 'vuex'
import ConsultaAsegurado from '@moduleSusalud/components/Acreditacion/BtnConsultaAsegurado.vue';
export default {
    components: {
        ConsultaAsegurado
    },

    props: {
        IdDocIdentidad: {
            type: Number,
        },
        NroDocumento: {
            type: String,
        }
    },

    data() {
        return {
            title: 'SUSALUD',
            icon: 'mdi-magnify',
            isLoading: false,
        }
    },

    computed: {
        ...mapState({
            tiposDocumentos: state => state.repo.maestras.tiposDocumentos,
        }),

        coAseguradoraDefault() {
            return this.$refs.ConsultaAsegurado?.coAseguradoraDefault || null;
        },
    },

    methods: {

        async open() {
            // const tiDocumento  = await this.getTiDocumento(idDocIdentidad);
            // if (!tiDocumento) return;
            const tiDocumento  = await this.getTiDocumento(this.IdDocIdentidad);
            this.configDefaultSearch(tiDocumento, this.NroDocumento, 'regafi');
            await this.$refs.ConsultaAsegurado.open();
        },

        onSelect(data) {
            this.$emit('select', data);
        },

        async search(idDocIdentidad, nuDocumento) {
            const tiDocumento  = await this.getTiDocumento(idDocIdentidad);
            if (!tiDocumento) return;

            this.configDefaultSearch(tiDocumento, nuDocumento);
            await this.$refs.ConsultaAsegurado.consultaAsegurado();
            const items = this.$refs.ConsultaAsegurado.items || [];
            const item = items.find(item => item._estado === 'VIGENTE'); // registro activo
            this.$refs.ConsultaAsegurado.close();
            if(item) {
                this.$refs.ConsultaAsegurado.onSelect(item);
            }
        },

        configDefaultSearch(tiDocumento = null, nuDocumento = null, querySource = 'iafas') {
            this.$refs.ConsultaAsegurado.querySource = querySource;
            this.$refs.ConsultaAsegurado.tipoConsulta = 'documento';
            this.$refs.ConsultaAsegurado.form.idReceptor = this.coAseguradoraDefault;
            this.$refs.ConsultaAsegurado.form.tiDocumento = tiDocumento || '1';
            this.$refs.ConsultaAsegurado.form.nuDocumento = nuDocumento;
        },

        getTiDocumento(idDocIdentidad) {
            const tipoDocumento = this.tiposDocumentos.find(item => item.value === idDocIdentidad);
            if (tipoDocumento) {
                return tipoDocumento.CodigoSuSalud;
            } else {
                console.warn(`Tipo de documento susalud no encontrado para documento de identidad: ${idDocIdentidad}`);
                return null;
            }
        },
    }
}
</script>