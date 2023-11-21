<template>
    <div style="height: 28px; display: flex; align-items: center;" >
        <label style="margin: 0; cursor: pointer;" @click="handleStatus">
            <v-icon v-if="value==trueValue" color="success">mdi-checkbox-outline</v-icon>
            <v-icon v-if="value==falseValue" color="error">mdi-close-box-outline N</v-icon>
            <v-icon v-if="value==nullValue">mdi-checkbox-blank-outline</v-icon>
            {{label}}
        </label>
    </div>
</template>

<script>
export default {

    props: {
        trueValue: {
            type: undefined,
            default: true,
        },
        falseValue: {
            type: undefined,
            default: false,
        },
        nullValue: {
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
            handler: function (value) {
                // if(value===undefined) {
                //     this.$emit('input', this.nullValue)
                // }
            },
        },
    },
    

    methods: {
        handleStatus(e) {
            if(this.value===this.trueValue) {
                this.$emit('input', this.falseValue)
            } else if(this.value===this.falseValue) {
                this.$emit('input', this.nullValue)
            } else if(this.value===this.nullValue) {
                this.$emit('input', this.trueValue)
            }else {
                this.$emit('input', this.trueValue)
            }
        }
    }
}
</script>

<style>

</style>
