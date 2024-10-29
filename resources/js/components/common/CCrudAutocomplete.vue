<template>
    <v-autocomplete :items="items" dense :outlined="outlined" hide-details="auto" :label="label" v-model="valueComputed"
        :error-messages="errorMessages" :clearable="clearable" :readonly="readonly" :solo="solo" :single-line="singleLine"
        :append-outer-icon="appendOuterIcon" @click:append-outer="$emit('click:appendOuter')" :loading="loading"
        :multiple="multiple">
        <template v-if="hiddeSelected" #selection="data">
        </template>
        <template #label v-if="!hideCrud">
            <slot name="label">
                <span>{{ label }}</span>
                <v-btn class="font-weight-bold font-custom control-label" color="primary" x-small dark fab
                    @click="$emit('click:crud')" tabindex="-1">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
            </slot>
        </template>
    </v-autocomplete>
</template>

<script>
export default {
    props: {
        items: {
            type: Array,
            default: () => []
        },
        label: {
            type: String,
        },
        value: {
            default: null
        },
        errorMessages: {
            type: [String, Array],
            default: () => []
        },
        clearable: {
            type: Boolean,
            default: false
        },
        readonly: {
            type: Boolean,
            default: false
        },
        outlined: {
            type: Boolean,
            default: false
        },
        solo: {
            type: Boolean,
            default: false
        },
        singleLine: {
            type: Boolean,
            default: false
        },
        appendOuterIcon: {
            type: String,
            default: null
        },
        loading: {
            type: Boolean,
            default: false
        },
        multiple: {
            type: Boolean,
            default: false
        },
        autoHideCrud: {
            type: Boolean,
            default: false
        },
        hiddeSelected: {
            type: Boolean,
            default: false
        }
    },
    computed: {
        valueComputed: {
            get() {
                return this.value;
            },
            set(value) {
                this.$emit('input', value);
            }
        },
        hideCrud() {
            if (this.autoHideCrud) {
                if (Array.isArray(this.value)) {
                    return this.value.length > 0;
                }
                return this.value;
            }
            return false;
        }
    }

}
</script>

<style></style>
