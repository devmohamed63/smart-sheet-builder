import React, { useState } from 'react';
import { HomePage } from './components/HomePage';
import { Login } from './components/Login';
import { Register } from './components/Register';
import { AllSheets } from './components/AllSheets';
import { CreateSheetStep1 } from './components/CreateSheetStep1';
import { CreateSheetStep2 } from './components/CreateSheetStep2';
import { EditSheet } from './components/EditSheet';
import { exportToExcel } from './utils/exportToCSV';

type Screen = 'home' | 'login' | 'register' | 'allSheets' | 'createStep1' | 'createStep2' | 'edit';

interface Sheet {
  id: number;
  title: string;
  columns: string[];
  data: { [key: string]: string }[];
  createdAt: string;
  updatedAt: string;
}

interface User {
  name: string;
  email: string;
}

// Mock data for demonstration
const mockSheets: Sheet[] = [
  {
    id: 1,
    title: 'Product Catalog',
    columns: ['Name', 'Price', 'Category'],
    data: [
      { Name: 'Laptop', Price: '$999', Category: 'Electronics' },
      { Name: 'Desk Chair', Price: '$299', Category: 'Furniture' },
      { Name: 'Monitor', Price: '$399', Category: 'Electronics' },
    ],
    createdAt: '2025-11-15 10:30 AM',
    updatedAt: '2025-11-20 3:45 PM',
  },
  {
    id: 2,
    title: 'Customer List',
    columns: ['Name', 'Email', 'Company'],
    data: [
      { Name: 'Jane Smith', Email: 'jane@example.com', Company: 'Acme Corp' },
      { Name: 'Bob Johnson', Email: 'bob@example.com', Company: 'Tech Inc' },
    ],
    createdAt: '2025-11-18 2:15 PM',
    updatedAt: '2025-11-28 9:20 AM',
  },
  {
    id: 3,
    title: 'Task Tracker',
    columns: ['Task', 'Status', 'Priority'],
    data: [
      { Task: 'Design homepage', Status: 'Completed', Priority: 'High' },
      { Task: 'Write documentation', Status: 'In Progress', Priority: 'Medium' },
      { Task: 'Review PRs', Status: 'Pending', Priority: 'Low' },
    ],
    createdAt: '2025-11-10 11:00 AM',
    updatedAt: '2025-11-29 1:30 PM',
  },
  {
    id: 4,
    title: 'Employee Directory',
    columns: ['Name', 'Department', 'Email'],
    data: [
      { Name: 'Sarah Wilson', Department: 'Engineering', Email: 'sarah@company.com' },
      { Name: 'Mike Davis', Department: 'Marketing', Email: 'mike@company.com' },
    ],
    createdAt: '2025-10-05 9:15 AM',
    updatedAt: '2025-11-25 4:20 PM',
  },
  {
    id: 5,
    title: 'Inventory Management',
    columns: ['SKU', 'Product', 'Quantity', 'Location'],
    data: [
      { SKU: 'SKU-001', Product: 'Widget A', Quantity: '150', Location: 'Warehouse 1' },
      { SKU: 'SKU-002', Product: 'Widget B', Quantity: '75', Location: 'Warehouse 2' },
    ],
    createdAt: '2025-11-22 1:45 PM',
    updatedAt: '2025-11-29 10:00 AM',
  },
  {
    id: 6,
    title: 'Sales Report Q4',
    columns: ['Month', 'Revenue', 'Growth'],
    data: [
      { Month: 'October', Revenue: '$125,000', Growth: '12%' },
      { Month: 'November', Revenue: '$142,000', Growth: '18%' },
    ],
    createdAt: '2025-11-01 8:30 AM',
    updatedAt: '2025-11-27 5:15 PM',
  },
  {
    id: 7,
    title: 'Project Milestones',
    columns: ['Milestone', 'Due Date', 'Status'],
    data: [
      { Milestone: 'Alpha Release', 'Due Date': '2025-12-15', Status: 'On Track' },
      { Milestone: 'Beta Testing', 'Due Date': '2026-01-20', Status: 'Planning' },
    ],
    createdAt: '2025-09-20 3:00 PM',
    updatedAt: '2025-11-26 2:30 PM',
  },
  {
    id: 8,
    title: 'Meeting Notes',
    columns: ['Date', 'Topic', 'Attendees'],
    data: [
      { Date: '2025-11-25', Topic: 'Sprint Planning', Attendees: '8' },
      { Date: '2025-11-28', Topic: 'Client Review', Attendees: '12' },
    ],
    createdAt: '2025-11-24 11:00 AM',
    updatedAt: '2025-11-29 9:45 AM',
  },
];

export default function App() {
  const [currentScreen, setCurrentScreen] = useState<Screen>('home');
  const [user, setUser] = useState<User | null>(null);
  const [sheets, setSheets] = useState<Sheet[]>(mockSheets);
  const [editingSheetId, setEditingSheetId] = useState<number | null>(null);
  const [newSheetData, setNewSheetData] = useState<{
    title: string;
    columns: string[];
    rows: number;
  } | null>(null);

  const handleNavigateToLogin = () => {
    setCurrentScreen('login');
  };

  const handleNavigateToRegister = () => {
    setCurrentScreen('register');
  };

  const handleNavigateHome = () => {
    if (user) {
      setCurrentScreen('allSheets');
    } else {
      setCurrentScreen('home');
    }
  };

  const handleLogin = (email: string, password: string) => {
    // Mock login - in real app, this would authenticate with backend
    setUser({ name: 'John Doe', email });
    setCurrentScreen('allSheets');
  };

  const handleRegister = (name: string, email: string, password: string) => {
    // Mock register - in real app, this would create account in backend
    setUser({ name, email });
    setCurrentScreen('allSheets');
  };

  const handleLogout = () => {
    setUser(null);
    setCurrentScreen('home');
  };

  const handleCreateStep1Next = (title: string, columns: string[], rows: number) => {
    setNewSheetData({ title, columns, rows });
    setCurrentScreen('createStep2');
  };

  const handleCreateStep2Back = () => {
    setCurrentScreen('createStep1');
  };

  const handleCreateStep2Save = (data: { [key: string]: string }[]) => {
    if (!newSheetData) return;

    const newSheet: Sheet = {
      id: sheets.length + 1,
      title: newSheetData.title,
      columns: newSheetData.columns,
      data,
      createdAt: new Date().toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
      }),
      updatedAt: new Date().toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
      }),
    };

    setSheets([...sheets, newSheet]);
    setNewSheetData(null);
    setCurrentScreen('allSheets');
    alert('Sheet created successfully!');
  };

  const handleCreateStep2SaveAndExport = (data: { [key: string]: string }[]) => {
    if (!newSheetData) return;
    
    // Export first
    exportToExcel(data, newSheetData.columns, newSheetData.title);
    
    // Then save
    handleCreateStep2Save(data);
  };

  const handleEditSheet = (id: number) => {
    setEditingSheetId(id);
    setCurrentScreen('edit');
  };

  const handleSaveEdit = (data: { [key: string]: string }[]) => {
    if (editingSheetId === null) return;

    setSheets(
      sheets.map((sheet) =>
        sheet.id === editingSheetId
          ? {
              ...sheet,
              data,
              updatedAt: new Date().toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
              }),
            }
          : sheet
      )
    );
    setEditingSheetId(null);
    setCurrentScreen('allSheets');
    alert('Changes saved successfully!');
  };

  const handleCancelEdit = () => {
    setEditingSheetId(null);
    setCurrentScreen('allSheets');
  };

  const handleExport = (id?: number, data?: { [key: string]: string }[]) => {
    if (id !== undefined) {
      // Export from All Sheets list
      const sheet = sheets.find((s) => s.id === id);
      if (sheet) {
        exportToExcel(sheet.data, sheet.columns, sheet.title);
      }
    } else if (data) {
      // Export from Edit/Create screen with provided data
      const sheet = editingSheetId ? sheets.find((s) => s.id === editingSheetId) : null;
      if (sheet) {
        exportToExcel(data, sheet.columns, sheet.title);
      }
    }
  };

  const handleDelete = (id: number) => {
    setSheets(sheets.filter((sheet) => sheet.id !== id));
  };

  const editingSheet = editingSheetId ? sheets.find((s) => s.id === editingSheetId) : null;

  return (
    <>
      {currentScreen === 'home' && (
        <HomePage
          userName={user?.name}
          isLoggedIn={!!user}
          onLogin={handleNavigateToLogin}
          onRegister={handleNavigateToRegister}
          onLogout={handleLogout}
          onGetStarted={() => setCurrentScreen('allSheets')}
        />
      )}

      {currentScreen === 'login' && (
        <Login
          onLogin={handleLogin}
          onNavigateToRegister={() => setCurrentScreen('register')}
        />
      )}

      {currentScreen === 'register' && (
        <Register
          onRegister={handleRegister}
          onNavigateToLogin={() => setCurrentScreen('login')}
        />
      )}

      {currentScreen === 'allSheets' && user && (
        <AllSheets
          userName={user.name}
          sheets={sheets}
          onLogout={handleLogout}
          onNavigateHome={handleNavigateHome}
          onCreateNew={() => setCurrentScreen('createStep1')}
          onEdit={handleEditSheet}
          onExport={(id) => handleExport(id)}
          onDelete={handleDelete}
        />
      )}

      {currentScreen === 'createStep1' && user && (
        <CreateSheetStep1
          userName={user.name}
          onLogout={handleLogout}
          onNext={handleCreateStep1Next}
          onCancel={() => setCurrentScreen('allSheets')}
        />
      )}

      {currentScreen === 'createStep2' && user && newSheetData && (
        <CreateSheetStep2
          userName={user.name}
          title={newSheetData.title}
          columns={newSheetData.columns}
          initialRows={newSheetData.rows}
          onLogout={handleLogout}
          onSave={handleCreateStep2Save}
          onSaveAndExport={handleCreateStep2SaveAndExport}
          onBack={handleCreateStep2Back}
          onCancel={() => setCurrentScreen('allSheets')}
        />
      )}

      {currentScreen === 'edit' && user && editingSheet && (
        <EditSheet
          userName={user.name}
          sheetId={editingSheet.id}
          title={editingSheet.title}
          columns={editingSheet.columns}
          initialData={editingSheet.data}
          createdAt={editingSheet.createdAt}
          updatedAt={editingSheet.updatedAt}
          onLogout={handleLogout}
          onSave={handleSaveEdit}
          onExport={(data) => handleExport(editingSheet.id, data)}
          onCancel={handleCancelEdit}
        />
      )}
    </>
  );
}
