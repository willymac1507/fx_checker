export type LatestRate = {
    date: string;
    base: string;
    quote: string;
    rate: number;
    diff: number;
}

export type Comparison = {
    comparison: string;
    diff: number;
    exchange: number;
}

export type Currency = {
    id: number;
    'iso-code': string;
    'iso-numeric': string;
    name: string;
    symbol: string;
    'start-date': string;
    'end-date': string;
    created_at: Date;
    updated_at: Date;
}
