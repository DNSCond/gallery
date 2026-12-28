# import pathlib, json
# from glob import glob
#
# for i in glob('universe-images/*/*/'):
#     with open(pathlib.Path(i) / 'main.json', 'rt', encoding='utf8') as file:
#         jsonic = json.load(file)
#         strx = str()
#         by = jsonic.get('by', 'ANTRequest')
#         if lastmod := jsonic.get('LastModified'):
#             strx = f'--- {jsonic['LastModified']} {by}\nCharacter Updated\n'
#         strx = f'{strx}--- {jsonic['creationDate']} {by}\nCharacter Created'
#     with open(pathlib.Path(i) / 'changelog.txt', 'wt', encoding='utf8') as file:
#         file.write(strx)
#     pass
# pass
