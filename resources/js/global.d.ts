import type axios from 'axios';

declare global {
    interface Window {
        axios: typeof axios;
        Alpine: {
            start: () => void;
        };
    }
}

export {};
