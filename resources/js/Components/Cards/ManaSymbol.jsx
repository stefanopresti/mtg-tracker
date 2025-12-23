export default function ManaSymbol({ symbol, size = 'md' }) {
    const sizeClasses = {
        sm: 'w-4 h-4 text-xs',
        md: 'w-6 h-6 text-sm',
        lg: 'w-8 h-8 text-base',
    };

    const colorClasses = {
        W: 'bg-yellow-100 text-yellow-800 border-yellow-300',
        U: 'bg-blue-100 text-blue-800 border-blue-300',
        B: 'bg-gray-800 text-white border-gray-600',
        R: 'bg-red-100 text-red-800 border-red-300',
        G: 'bg-green-100 text-green-800 border-green-300',
        C: 'bg-gray-100 text-gray-800 border-gray-300',
    };

    return (
        <div className={`${sizeClasses[size]} ${colorClasses[symbol] || colorClasses.C} rounded-full border-2 flex items-center justify-center font-bold`}>
            {symbol}
        </div>
    );
}
