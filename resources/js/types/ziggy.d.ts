declare module 'ziggy-js' {
    export interface RouteParams {
        [key: string]: string | number | boolean | undefined;
    }

    export interface Config {
        url: string;
        port: number | null;
        defaults: RouteParams;
        routes: Record<string, {
            uri: string;
            methods: string[];
            parameters?: string[];
            bindings?: Record<string, string>;
        }>;
    }

    export default function route(
        name: string,
        params?: RouteParams | string | number,
        absolute?: boolean,
        config?: Config
    ): string;
}

declare global {
    function route(
        name: string,
        params?: Record<string, string | number | boolean | undefined> | string | number,
        absolute?: boolean
    ): string;
}

export {};
