// extractHeaders
export function extractHeaders(document) {
    // noinspection JSPrimitiveTypeWrapperUsage
    const links = Array(), metas = new Array;
    for (let each of document.head.children) {
        switch (each.tagName) {
            case "META":
                if (each.hasAttribute('name'))
                    metas.push({name: each.name, content: each.content});
                break;
            case "LINK":
                links.push({rel: each.rel.split(/\s+/), href: each.href});
                break;
        }
    }
    return 'Metas:\n    ' + metas.map(({name, content}) => `${name}: ${content}`).join('\n    ')
        + '\nLinks:\n    ' + links.map(({rel, href}) => `${rel}: ${href}`).join('\n    ') + '\n---';
}

// console.info(JSON.stringify(extractHeaders(document), null, 2));
console.info(extractHeaders(document))
//echo "\x3cSCRIPT src=test-head.js type=module>\x3c/SCRIPT>";
