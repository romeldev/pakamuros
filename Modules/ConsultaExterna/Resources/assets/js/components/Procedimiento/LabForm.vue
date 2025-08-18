<template>
    <v-card-text class="pt-0">
        <v-row v-if="loadingMeta" class="m-0 p-0">
            <v-progress-linear indeterminate color="primary" />
        </v-row>
        <v-row class="mt-1" v-if="labs.length">
            <v-col cols="12" sm="4" v-for="(item, index) in formLabs" :key="index">
                <v-autocomplete
                    v-if="!isLabNumeric(form[item.form])"
                    dense
                    outlined
                    clearable
                    :items="labs"
                    :label="`Lab ${item.value}`"
                    v-model="form[item.form]"
                    hide-details="auto"
                    :error="form.errors.has(item.form)"
                    :error-messages="form.errors.get(item.form)"
                    
                />
                <v-text-field
                    v-if="isLabNumeric(form[item.form])"
                    :label="`Número Lab ${item.value}`"
                    type="Number"
                    v-model="form[item.formNumeric]"
                    hide-details="auto"
                    dense outlined
                    :error="form.errors.has(item.formNumeric)"
                    :error-messages="form.errors.get(item.formNumeric)" 
                    append-icon="mdi-close-circle-outline"
                    @click:append="removeTypeNumeric(item.value)" 
                />
            </v-col>
        </v-row>
    </v-card-text>
</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        form: { type: Object },
        meta: { type: Object},
        readonly: {type: Boolean},
        clearable: {type: Boolean},
    },

    components: {
        
    },

    data() {
        return {

            COD_LAB_NUMERICO: 999999,

            formLabs: [
                { value : 1, form: 'IdHisLab', formNumeric: 'LabNumeric' },
                { value : 2, form: 'IdHisLab2', formNumeric: 'Lab2Numeric' },
                { value : 3, form: 'IdHisLab3', formNumeric: 'Lab3Numeric' }
            ],
            loadingMeta:false
        }
    },

    async created(){
        await this.getMeta();
    },

    computed:{
        ...mapState({
            labs: (state) => state.externa.atencion.labs,
        }),

    },

    methods: {
        isLabNumeric(IdHisLab){ 
            return this.labs.find(item => item.value == IdHisLab)?.data.Codigo == this.COD_LAB_NUMERICO
        },

        removeTypeNumeric(lab){

            switch (lab) {
                case 1:
                    this.form.IdHisLab = null
                    this.form.LabNumeric = null
                    break
                case 2:
                    this.form.IdHisLab2 = null
                    this.form.Lab2Numeric = null
                    break
                case 3:
                    this.form.IdHisLab3 = null
                    this.form.Lab3Numeric = null
                    break
                default:
                    break;
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                await this.$store.dispatch('externa/atencion/getLabs')
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
    }
}
</script>

<style></style>
