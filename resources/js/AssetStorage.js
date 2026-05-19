export function AssetStorage(impl, leader) {
    if (!(impl instanceof Storage)) {
        throw new Error("AssetStorage: storage implementation does not conform with Storage API");
    }
    this.impl = impl;
    this.leader = leader;
}
AssetStorage.prototype.has = function(key) {
    return this.impl.getItem(`${this.leader}:${key}`) !== null;
};
AssetStorage.prototype.retrieve = function(key) {
    const item = this.impl.getItem(`${this.leader}:${key}`);
    return item ? JSON.parse(item) : null;
};
AssetStorage.prototype.remove = function (key) {
    this.impl.removeItem(`${this.leader}:${key}`);
};
AssetStorage.prototype.store = function(key, val) {
    this.impl.setItem(`${this.leader}:${key}`, JSON.stringify(val));
};
AssetStorage.prototype.iter = function() {
    const that = this;
    return {
        [Symbol.iterator]() {
            let i = 0;
            return {
                next: () => {
                    while (i < that.impl.length) {
                        const key = that.impl.key(i);
                        i++;
                        if (key && key.startsWith(that.leader)) {
                            const id = key.split(':')[2];
                            return {
                                done: false,
                                value: {
                                    id,
                                    asset: JSON.parse(that.impl.getItem(key))
                                }
                            };
                        }
                    }
                    return { done: true };
                }
            }
        }
    }
};
AssetStorage.prototype.clear = function() {
    for (let e of this.iter()) {
        this.remove(e.id);
    }
};
