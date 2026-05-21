import React from 'react';
import { NavLink } from 'react-router-dom';

type Props = {
  isOpen?: boolean;
  onClose?: () => void;
};

const Sidebar: React.FC<Props> = ({ isOpen = false, onClose }) => {
  const navItems = [
    { path: '/dashboard', label: '📊 Dashboard' },
    { path: '/salespeople', label: '👥 Salespeople' },
    { path: '/items', label: '🥖 Items' },
    { path: '/assignments', label: '📋 Assignments' },
    { path: '/customers', label: '👨‍👩‍👧‍👦 Customers' },
    { path: '/deliveries', label: '🚚 Deliveries' },
    { path: '/bills', label: '🧾 Bills' },
    { path: '/reports', label: '📈 Reports' },
  ];

  return (
    <>
      {/* Desktop sidebar */}
      <aside className="hidden md:block w-64 bg-white shadow-lg">
        <div className="p-6">
          <div className="mb-8 text-center">
            <div className="text-6xl mb-2">🥐</div>
            <h2 className="text-xl font-bold text-amber-700">Bakery System</h2>
          </div>

          <nav className="space-y-2">
            {navItems.map((item) => (
              <NavLink
                key={item.path}
                to={item.path}
                className={({ isActive }) =>
                  `block px-4 py-3 rounded-lg transition-all duration-200 ${
                    isActive
                      ? 'bg-amber-100 text-amber-700 font-medium'
                      : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600'
                  }`
                }
              >
                {item.label}
              </NavLink>
            ))}
          </nav>
        </div>
      </aside>

      {/* Mobile overlay sidebar */}
      <div className={`fixed inset-0 z-40 md:hidden ${isOpen ? '' : 'pointer-events-none'}`} aria-hidden={!isOpen}>
        <div
          className={`absolute inset-0 bg-black bg-opacity-30 transition-opacity ${isOpen ? 'opacity-100' : 'opacity-0'}`}
          onClick={onClose}
        />

        <div className={`relative h-full w-64 bg-white shadow-lg transform transition-transform ${isOpen ? 'translate-x-0' : '-translate-x-full'}`}>
          <div className="p-6">
            <div className="mb-4 flex items-center justify-between">
              <div className="text-4xl">🥐</div>
              <button onClick={onClose} className="p-2 rounded hover:bg-amber-50">
                <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 text-amber-700" viewBox="0 0 20 20" fill="currentColor">
                  <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
                </svg>
              </button>
            </div>

            <h2 className="text-lg font-bold text-amber-700 mb-4">Bakery System</h2>

            <nav className="space-y-2">
              {navItems.map((item) => (
                <NavLink
                  key={item.path}
                  to={item.path}
                  onClick={onClose}
                  className={({ isActive }) =>
                    `block px-4 py-3 rounded-lg transition-all duration-200 ${
                      isActive
                        ? 'bg-amber-100 text-amber-700 font-medium'
                        : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600'
                    }`
                  }
                >
                  {item.label}
                </NavLink>
              ))}
            </nav>
          </div>
        </div>
      </div>
    </>
  );
};

export default Sidebar;