# from datetime import datetime, timezone
import json, pathlib

# iso_string = datetime.now(timezone.utc)\
#             .isoformat(timespec='milliseconds')\
#             .replace('+00:00', 'Z')
# iso_string = re.sub('\\.\\d+', '', iso_string)
imagep = pathlib.Path('universe-images')
images = pathlib.Path('universe-images/Favicond-Unknown')
if (images / (path := input('charactername:'))).exists():
    input('name already exists')
    exit()

(images / path / 'gallery/ai').mkdir(parents=True, exist_ok=True)
with open(images / path / 'main.json', 'wt', encoding='utf8') as file:
    file.write(json.dumps(dict(
        name='/*Unknown-Name*/',
        UniverseId='Favicond-Unknown',
        creationDate='1970-01-01T00:00:00Z'), indent=2))
with (open(imagep / 'main' / 'placeholder.kra', 'rb') as src,
      open(images / path / 'main.kra', 'wb') as out):
    out.write(src.read())
with open(images / path / 'changelog.txt', 'wt', encoding='utf8') as file:
    file.write('--- 1970-01-01T00:00:00Z ANTRequest\nCharacter Created')
pass
