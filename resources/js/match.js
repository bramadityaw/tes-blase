/*
 * Thrown when the syntax of
 * pattern matching is not obeyed
 */
class PatternMatchError extends Error {
    constructor(message) {
        super(message);
        this.name = 'PatternMatchError';
    }
}

/*
 * Thrown when a pattern fails
 * to match the scrutinee.
 */
class NoMatchingPatternError extends Error {
    constructor(message) {
        super(message);
        this.name = 'NoMatchingPatternError';
    }
}

Object.defineProperty(window, 'otherwise', {value: Symbol("otherwise"), writable: false});

// Source: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Operators/typeof#custom_method_that_gets_a_more_specific_type
function typeOf(value) {
  if (value === null) {
    return "null";
  }
  const baseType = typeof value;
  // Primitive types
  if (!["object", "function"].includes(baseType)) {
    return baseType;
  }

  // Symbol.toStringTag often specifies the "display name" of the
  // object's class. It's used in Object.prototype.toString().
  const tag = value[Symbol.toStringTag];
  if (typeof tag === "string") {
    return tag;
  }

  // If it's a function whose source code starts with the "class" keyword
  if (
    baseType === "function" &&
    Function.prototype.toString.call(value).startsWith("class")
  ) {
    return "class";
  }

  // The name of the constructor; for example `Array`, `GeneratorFunction`,
  // `Number`, `String`, `Boolean` or `MyCustomClass`
  const className = value.constructor.name;
  if (typeof className === "string" && className !== "") {
    return className;
  }

  // At this point there's no robust way to get the type of value,
  // so we use the base implementation.
  return baseType;
}

window.matches = (e, pat) => {
    if (pat === null) return e === null;

    const patType = typeof pat;

    switch (patType) {
        case "undefined":
            throw new PatternMatchError("Pattern is undefined!");
        case "symbol":
            if (pat === window.otherwise) return true;
            return e === pat;
        case "boolean":
        case "number":
        case "bigint":
        case "string":
            const eType = typeof e;
            if (eType !== patType) throw new PatternMatchError(`Expected ${typeOf(pat)}, found ${typeOf(e)}`);
            return e === pat;
        case "object":
            if (pat instanceof RegExp) {
                if (typeof e === "string") {
                    return pat.test(e);
                }
                throw new PatternMatchError("Expected String, found " + typeOf(e));
            } else {
                throw new NoMatchingPatternError(`Pattern ${pat} of type ${typeOf(pat)} not matched for scrutinee of type ${typeOf(e)} \n ${JSON.stringify(e)}`);
            }
            break;
        case "function":
            return e instanceof pat;
    }
}

window.ignore = () => {}

window.match = e => (...alts) => {
    if (!alts || alts.length == 0) {
        throw new PatternMatchError("Empty alternatives!");
    }
    let i = 0
    for (const alt of alts) {
        i += 1;
        if (alt.length != 2) {
            throw new PatternMatchError("Match arm must be a pair of [pattern, function]");
        }
        const [pat, action] = alt;
        if (!(action instanceof Function)) {
            throw new PatternMatchError("Match arm must be a function.");
        }
        if ((typeof e === 'boolean') && e) {
            return action(e);
        }
        try {
            if (matches(e, pat)) {
                if (pat instanceof RegExp) {
                    return action(...pat.exec(e));
                }
                return action(e);
            }
            const type = typeof e === 'object' ? e.constructor.name : typeof e;
            throw new NoMatchingPatternError("Unexhaustive pattern match for expression " + JSON.stringify(e) + " of type " + type );
        } catch (e) {
            if (e instanceof NoMatchingPatternError && i < alts.length) continue;
            throw e;
        }
    }
}
