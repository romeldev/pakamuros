<template>
    <v-card-text class="pt-0">
        <v-row v-if="loadingMeta" class="m-0 p-0">
            <v-progress-linear indeterminate color="primary" />
        </v-row>
        <v-row class="mt-1" v-if="labs.length">
            <v-col cols="12" sm="4" v-for="(item, index) in formLabs" :key="index">
                <v-autocomplete
                    dense outlined
                    :clearable="clearable" :readonly="readonly"
                    :items="meta.hisLab"
                    label="Lab 1"
                    v-model="form.IdHisLab"
                    hide-details="auto"
                    :error="form.errors.has(item.form)"
                    :error-messages="form.errors.get(item.form)"

                />
                <v-text-field
                    label="Número Lab 1"
                    type="number"
                    :clearable="clearable" :readonly="readonly"
                    v-model="form.LabNumeric"
                    hide-details="auto"
                    dense outlined
                    :error="form.errors.has('LabNumeric')"
                    :error-messages="form.errors.get('LabNumeric')"
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(1)"
                />
            </v-col>

            <!-- campo lab 2 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab2)">
                <v-autocomplete dense outlined
                    :items="meta.hisLab"
                    label="Lab 2"
                    :clearable="clearable" :readonly="readonly"
                    v-model="form.IdHisLab2"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab2')"
                    :error-messages="form.errors.get('IdHisLab2')"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab2)">
                <v-text-field
                    label="Número Lab 2"
                    type="number"
                    v-model="form.Lab2Numeric"
                    hide-details="auto"
                    dense outlined
                    :clearable="clearable" :readonly="readonly"
                    :error="form.errors.has('Lab2Numeric')"
                    :error-messages="form.errors.get('Lab2Numeric')"
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(2)"
                />
            </v-col>

            <!-- campo lab 3 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab3)">
                <v-autocomplete dense outlined
                    :items="meta.hisLab"
                    label="Lab 3"
                    :clearable="clearable" :readonly="readonly"
                    v-model="form.IdHisLab3"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab3')"
                    :error-messages="form.errors.get('IdHisLab3')"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab3)">
                <v-text-field
                    label="Número Lab 3"
                    type="number"
                    v-model="form.Lab3Numeric"
                    hide-details="auto"
                    dense outlined
                    :clearable="clearable" :readonly="readonly"
                    :error="form.errors.has('Lab3Numeric')"
                    :error-messages="form.errors.get('Lab3Numeric')"
                    :append-icon="clearable ? 'mdi-close-circle-outline' : undefined"
                    @click:append="removeTypeNumeric(3)"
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
