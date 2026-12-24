const numberFormatter = new Intl.NumberFormat('en-GB', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
});

export const formatNumber = (value: number) => numberFormatter.format(value);
