<template>
    <v-card-text class="pt-0">
        <v-row class="mt-1">
            <!-- campo lab 1 -->
            <v-col cols="12" sm="4" v-if="!isLabNumeric(form.IdHisLab)">
                <v-autocomplete
                    dense
                    outlined
                    clearable
                    :items="meta.hisLab"
                    label="Lab 1"
                    v-model="form.IdHisLab"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab')"
                    :error-messages="form.errors.get('IdHisLab')"
                    
                />
            </v-col>
            <v-col cols="12" sm="4" v-if="isLabNumeric(form.IdHisLab)">
                <v-text-field
                    label="Número Lab 1"
                    v-model="form.LabNumeric"
                    hide-details="auto"
                    dense outlined
                    :error="form.errors.has('LabNumeric')"
                    :error-messages="form.errors.get('LabNumeric')" 
                    append-icon="mdi-information-outline"
                    @click:append="miFuncion" 
                />
            </v-col>

            <!-- campo lab 2 -->
            <v-col cols="12" sm="4">
                <v-autocomplete dense outlined clearable
                    :items="meta.hisLab"
                    label="Lab 2"
                    v-model="form.IdHisLab2"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab2')"
                    :error-messages="form.errors.get('IdHisLab2')"
                >
                </v-autocomplete>
            </v-col>

            <!-- campo lab 3 -->
            <v-col cols="12" sm="4">
                <v-autocomplete dense outlined clearable
                    :items="meta.hisLab"
                    label="Lab 3"
                    v-model="form.IdHisLab3"
                    hide-details="auto"
                    :error="form.errors.has('IdHisLab3')"
                    :error-messages="form.errors.get('IdHisLab3')"
                >
                </v-autocomplete>
            </v-col>
        </v-row>
    </v-card-text>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        meta: { type: Object}
    },

    components: {
        
    },

    data() {
        return {

            COD_LAB_NUMERICO: 999999
        }
    },

    created(){
    },

    methods: {
        isLabNumeric(IdHisLab){ 
            return this.meta.hisLab.find(item => item.value == IdHisLab)?.data.Codigo == this.COD_LAB_NUMERICO
        },

        changeLab(){
            if(!this.isLabNumeric(this.form.IdHisLab)) this.form.LabNumeric = null
            if(!this.isLabNumeric(this.form.IdHisLab2)) this.form.Lab2Numeric = null
            if(!this.isLabNumeric(this.form.IdHisLab3)) this.form.Lab3Numeric = null
        },

        miFuncion(){

        }
    }
}
</script>

<style></style>
