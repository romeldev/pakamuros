<template>
    <div style="height: 28px; display: flex; align-items: center;" >
        <label style="margin: 0; cursor: pointer;" @click="hangeStatus">
            <v-icon v-if="status==this.valueTrue" color="success">mdi-checkbox-outline</v-icon>
            <v-icon v-if="status==this.valueFalse" color="error">mdi-close-box-outline N</v-icon>
            <v-icon v-if="status==this.valueNull">mdi-checkbox-blank-outline</v-icon>
            {{label}}
            <!-- {{label}} {{ status}} -->

            va: {{ value }}
        </label>
    </div>
</template>

<script>
export default {

    props: {
        valueTrue: {
            type: String,
            default: 'SI',
        },
        valueFalse: {
            type: String,
            default: 'NO',
        },
        valueNull: {
            type: String,
            default: null,
        },
        value: {
            type: undefined
        },
        label: {
            type: undefined
        },
    },

    data() {
        return {
            status: 'NULL'
        }
    },

    watch: {
        value: {
            immediate: true,
            handler: function (val) {
                console.log('watch value', val)
                if(val!==this.valueNull && val!==this.valueTrue && val!==this.valueFalse) {
                    this.status = this.valueNull
                    this.$emit('input', this.status)
                    // this.$emit('change', this.status)
                }
            },
        },

        status: {
            immediate: true,
            handler: function (val) {
                this.$emit('input', this.status)
                // this.$emit('change', this.status)
            },
        }
    },

    methods: {
        hangeStatus() {
            if(this.status == this.valueNull) {
                this.status = this.valueTrue
            } else if(this.status==this.valueTrue) {
                this.status = this.valueFalse
            } else if(this.status==this.valueFalse) {
                this.status = this.valueNull
            }
        }
    }
}
</script>

<style>

</style>
