class UnreachableError extends Error {
    constructor(reached) {
        super(`unreachable: ${reached}`);
        this.name = 'UnreachableError';
    }
}
