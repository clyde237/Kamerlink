<div class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50" id="cvModal">
    <div class="bg-white rounded-xl p-8 max-w-5xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Choisissez votre modèle de CV</h2>
            <button type="button" class="text-gray-500 hover:text-gray-800 text-3xl" onclick="document.getElementById('cvModal').remove()">×</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Modèle 1 -->
            <div class="border rounded-lg overflow-hidden shadow hover:shadow-xl transition">
                <div class="h-64 bg-gray-100 flex items-center justify-center text-gray-500">
                    Aperçu Modèle 1
                </div>
                <div class="p-4">
                    <h3 class="font-semibold mb-2">Modèle Classique Bleu</h3>
                    <p class="text-sm text-gray-600 mb-4">Design professionnel, colonnes, adapté aux profils techniques</p>
                    <div class="flex gap-3">
                        <a href="{{ route('candidat.cv.preview', 1) }}" target="_blank"
                           class="flex-1 text-center py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Aperçu
                        </a>
                        <a href="{{ route('candidat.cv.download', 1) }}"
                           class="flex-1 text-center py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Télécharger PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Modèle 2 -->
            <div class="border rounded-lg overflow-hidden shadow hover:shadow-xl transition">
                <div class="h-64 bg-gray-100 flex items-center justify-center text-gray-500">
                    Aperçu Modèle 2
                </div>
                <div class="p-4">
                    <h3 class="font-semibold mb-2">Modèle Moderne Jaune</h3>
                    <p class="text-sm text-gray-600 mb-4">Style créatif, photo centrale, bon pour marketing/design</p>
                    <div class="flex gap-3">
                        <a href="{{ route('candidat.cv.preview', 2) }}" target="_blank"
                           class="flex-1 text-center py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Aperçu
                        </a>
                        <a href="{{ route('candidat.cv.download', 2) }}"
                           class="flex-1 text-center py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Télécharger PDF
                        </a>
                    </div>
                </div>
            </div>


        </div>

        <div class="mt-8 text-center text-sm text-gray-500">
            Les PDF sont générés à partir de vos informations enregistrées dans votre profil.
        </div>
    </div>
</div>
