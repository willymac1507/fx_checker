const flags = import.meta.glob('/resources/js/assets/flags/*.webp', {
    import: 'default',
    eager: true,
})

export function getFlag(country: string): any {
    return flags[`/resources/js/assets/flags/${country}.webp`]
}
